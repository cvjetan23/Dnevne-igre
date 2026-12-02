<?php
defined('ABSPATH') || exit;

final class SND_SEO {
    private const IMAGE_WIDTH = 1200;
    private const IMAGE_HEIGHT = 630;

    public static function register() {
        add_filter('wpseo_frontend_presenter_classes', array(__CLASS__, 'yoast_presenters'), PHP_INT_MAX);
        add_filter('wpseo_exclude_from_sitemap_by_post_ids', array(__CLASS__, 'yoast_sitemap_exclusions'));
        add_filter('wpseo_sitemap_entry', array(__CLASS__, 'yoast_sitemap_entry'), 10, 3);
        add_filter('jetpack_enable_open_graph', array(__CLASS__, 'jetpack_open_graph'));
        add_filter('slim_seo_open_graph_tags', array(__CLASS__, 'open_graph_tags'));
        foreach (array('type', 'image', 'image_width', 'image_height', 'image_type', 'image_alt') as $property) {
            add_filter('slim_seo_open_graph_' . $property, function ($original) use ($property) {
                $values = self::open_graph_values();
                return $values[$property] ?? $original;
            }, PHP_INT_MAX);
        }
        add_filter('slim_seo_twitter_card_image', array(__CLASS__, 'twitter_image'), PHP_INT_MAX);
        add_action('wp_head', array(__CLASS__, 'twitter_metadata'), 4);
        add_filter('slim_seo_robots_index', array(__CLASS__, 'slim_index'), 10, 2);
        add_filter('wp_robots', array(__CLASS__, 'robots'));
        add_filter('slim_seo_sitemap_post_ignore', array(__CLASS__, 'slim_sitemap_ignore'), 10, 2);
        add_action('slim_seo_sitemap_before_output', array(__CLASS__, 'slim_sitemap_links'));
        add_filter('wp_sitemaps_posts_entry', array(__CLASS__, 'core_sitemap_entry'), 10, 2);
        add_filter('wp_sitemaps_posts_query_args', array(__CLASS__, 'core_sitemap_query'), 10, 2);
    }

    public static function page($view) {
        static $copy;
        if ($copy === null) {
            $copy = json_decode(file_get_contents(SND_DIR . 'data/seo.json'), true);
        }
        return $copy[$view][SND_I18n::lang()] ?? $copy[$view]['sr'] ?? array();
    }

    public static function title($view) {
        $page = self::page($view);
        if (!$page) {
            return '';
        }
        $brand = SND_Settings::get('app_name');
        if ($view === 'home') {
            return str_replace('Srbija na dlanu', $brand, $page[1]);
        }
        return $page[1] . ' | ' . $brand;
    }

    public static function default_language() {
        return SND_Settings::get('default_language', 'sr');
    }

    public static function indexable($view) {
        return !in_array($view, array('games', 'login', 'account', 'ranking'), true)
            && (!in_array($view, SND_Kinds::ALL, true) || SND_Settings::get($view . '_enabled'));
    }

    private static function image() {
        $view = SND_Site::view();
        if (!$view || !self::indexable($view)) {
            return array();
        }
        $image_view = in_array($view, SND_Kinds::ALL, true) ? $view : 'home';
        $copy = self::page($image_view);
        return array(
            'url' => SND_URL . 'assets/share/' . $image_view . '-' . SND_I18n::lang() . '.jpg',
            'alt' => $copy[0] . ' – ' . $copy[3],
        );
    }

    public static function open_graph_values() {
        if (!SND_Site::view()) {
            return array();
        }
        $values = array('type' => 'website');
        $image = self::image();
        if ($image) {
            $values += array(
                'image' => $image['url'],
                'image_type' => 'image/jpeg',
                'image_width' => self::IMAGE_WIDTH,
                'image_height' => self::IMAGE_HEIGHT,
                'image_alt' => $image['alt'],
            );
        }
        return $values;
    }

    public static function open_graph_tags($properties) {
        if (!SND_Site::view()) {
            return $properties;
        }
        $properties = array_diff($properties, array('article:published_time', 'article:modified_time', 'og:updated_time'));
        return array_values(array_unique(array_merge($properties, array('og:image:type', 'og:image:width', 'og:image:height', 'og:image:alt'))));
    }

    public static function twitter_image($original) {
        return self::image()['url'] ?? $original;
    }

    public static function twitter_metadata() {
        $image = self::image();
        if (!$image) {
            return;
        }
        // Slim SEO supplies the card and image, while title and description fall back to Open Graph.
        if (!class_exists('SlimSEO\\MetaTags\\Title')) {
            echo '<meta name="twitter:card" content="summary_large_image">';
            echo '<meta name="twitter:image" content="' . esc_url($image['url']) . '">';
        }
        echo '<meta name="twitter:image:alt" content="' . esc_attr($image['alt']) . '">';
    }

    public static function with_game_schema($graph, $view, $canonical) {
        $image = self::image();
        if (!$image) {
            return $graph;
        }
        $game = in_array($view, SND_Kinds::ALL, true);
        foreach ($graph as &$node) {
            if (in_array('WebPage', (array) ($node['@type'] ?? array()), true)) {
                $node['image'] = $image['url'];
                if ($game) {
                    $node['mainEntity'] = array('@id' => $canonical . '#game');
                }
            }
        }
        unset($node);
        if ($game) {
            $graph[] = array(
                '@type' => 'VideoGame',
                '@id' => $canonical . '#game',
                'name' => self::page($view)[0],
                'url' => $canonical,
                'description' => SND_Site::description(),
                'inLanguage' => SND_I18n::html_lang(),
                'gamePlatform' => 'Web browser',
                'isAccessibleForFree' => true,
                'image' => $image['url'],
                'mainEntityOfPage' => array('@id' => $canonical . '#webpage'),
            );
        }
        return $graph;
    }

    public static function slim_index($indexed, $post_id) {
        return $indexed && (!$post_id || self::indexable(get_post_meta($post_id, '_snd_app_view', true)));
    }

    public static function robots($robots) {
        if (!self::indexable(SND_Site::view())) {
            $robots['noindex'] = true;
        }
        return $robots;
    }

    public static function yoast_presenters($presenters) {
        return SND_Site::view() ? array() : $presenters;
    }

    public static function jetpack_open_graph($enabled) {
        return SND_Site::view() ? false : $enabled;
    }

    public static function yoast_sitemap_exclusions($ids) {
        foreach (get_option('snd_pages', array()) as $view => $id) {
            if (!self::indexable($view)) {
                $ids[] = (int) $id;
            }
        }
        return array_unique($ids);
    }

    public static function yoast_sitemap_entry($entry, $type, $post) {
        return $type === 'post' && $post instanceof WP_Post && isset($entry['loc'])
            ? self::core_sitemap_entry($entry, $post) : $entry;
    }

    public static function slim_sitemap_ignore($ignore, $post) {
        return $ignore || !self::slim_index(true, $post->ID);
    }

    public static function slim_sitemap_links() {
        add_filter('page_link', array(__CLASS__, 'sitemap_url'), 10, 2);
    }

    public static function sitemap_url($url, $post_id) {
        $view = get_post_meta($post_id, '_snd_app_view', true);
        return $view && self::indexable($view) ? SND_I18n::url($url, self::default_language()) : $url;
    }

    public static function core_sitemap_entry($entry, $post) {
        $entry['loc'] = self::sitemap_url($entry['loc'], $post->ID);
        return $entry;
    }

    public static function core_sitemap_query($args, $post_type) {
        if ($post_type !== 'page') {
            return $args;
        }
        foreach (get_option('snd_pages', array()) as $view => $id) {
            if (!self::indexable($view)) {
                $args['post__not_in'][] = (int) $id;
            }
        }
        return $args;
    }
}
