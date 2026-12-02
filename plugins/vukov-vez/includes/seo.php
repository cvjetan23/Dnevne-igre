<?php
defined('ABSPATH') || exit;

function vv_seo() {
    $labels = vv_strings();
    return array(
        'locale' => 'sr_RS',
        'title' => 'Vukov vez – dnevna igra starih reči',
        'description' => $labels['seo'], 'image' => vv_asset('share.jpg'), 'url' => vv_url(),
    );
}
add_filter('pre_get_document_title', static function ($title) { return vv_is_page() ? vv_seo()['title'] : $title; }, PHP_INT_MAX);
add_filter('wpseo_frontend_presenter_classes', static function ($classes) { return vv_is_page() ? array() : $classes; }, PHP_INT_MAX);
add_filter('jetpack_enable_open_graph', static function ($enabled) { return vv_is_page() ? false : $enabled; });
foreach (array('meta_title' => 'title', 'meta_description' => 'description', 'canonical_url' => 'url',
    'open_graph_title' => 'title', 'open_graph_description' => 'description', 'open_graph_url' => 'url', 'open_graph_image' => 'image',
    'open_graph_locale' => 'locale', 'twitter_card_image' => 'image') as $vv_filter => $vv_field) {
    add_filter('slim_seo_' . $vv_filter, static function ($value) use ($vv_field) {
        return vv_is_page() ? vv_seo()[$vv_field] : $value;
    }, PHP_INT_MAX);
}
unset($vv_filter, $vv_field);
add_filter('slim_seo_schema_graph', static function ($graph) { return vv_is_page() ? array() : $graph; });
foreach (array('type' => 'website', 'image_width' => 1200, 'image_height' => 630, 'image_alt' => 'Vukov vez – ornament inspirisan pirotskim ćilimom') as $vv_property => $vv_value) {
    add_filter('slim_seo_open_graph_' . $vv_property, static function ($value) use ($vv_value) {
        return vv_is_page() ? $vv_value : $value;
    }, PHP_INT_MAX);
}
unset($vv_property, $vv_value);
add_filter('slim_seo_open_graph_tags', static function ($tags) {
    return vv_is_page() ? array_diff($tags, array('article:published_time', 'article:modified_time', 'og:updated_time')) : $tags;
});
add_action('wp_head', static function () {
    if (!vv_is_page()) {
        return;
    }
    $seo = vv_seo();
    if (!class_exists('SlimSEO\MetaTags\Title')) {
        echo '<meta name="description" content="' . esc_attr($seo['description']) . '">' . "\n";
        echo '<link rel="canonical" href="' . esc_url($seo['url']) . '">' . "\n";
        $properties = array_intersect_key($seo, array_flip(array('title', 'description', 'url', 'image', 'locale'))) + array('type' => 'website');
        foreach ($properties as $key => $value) {
            echo '<meta property="og:' . esc_attr($key) . '" content="' . esc_attr($value) . '">' . "\n";
        }
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '<meta name="twitter:image" content="' . esc_url($seo['image']) . '">' . "\n";
        echo '<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">' . "\n";
        echo '<meta property="og:image:alt" content="Vukov vez – ornament inspirisan pirotskim ćilimom">' . "\n";
    }
    $schema = array('@context' => 'https://schema.org', '@type' => 'VideoGame', 'name' => 'Vukov vez', 'url' => $seo['url'],
        'description' => $seo['description'], 'image' => $seo['image'], 'inLanguage' => 'sr-Latn',
        'isAccessibleForFree' => true, 'gamePlatform' => 'Web browser');
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}, 5);
