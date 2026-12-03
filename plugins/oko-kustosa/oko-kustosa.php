<?php
/**
 * Plugin Name: Oko kustosa
 * Description: Dnevni kviz o srpskom slikarstvu. Putanja: /oko-kustosa/.
 * Version: 1.3.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: Đorđe Cvjetan
 * Text Domain: oko-kustosa
 */

defined('ABSPATH') || exit;
define('OKO_VERSION', '1.3.0');
require_once __DIR__ . '/game.php';
require_once __DIR__ . '/rounds.php';
require_once __DIR__ . '/seo.php';

function oko_game_page() {
    $id = (int) get_option('cvjetan_oko_kustosa_page');
    return $id && is_page($id) && !is_feed() && !is_embed();
}

function oko_install() {
    $saved = (int) get_option('cvjetan_oko_kustosa_page');
    $existing = get_page_by_path('oko-kustosa', OBJECT, 'page');
    if ($existing) {
        if ($saved !== (int) $existing->ID) {
            wp_die('Putanja /oko-kustosa/ je već zauzeta.');
        }
        return;
    }
    $id = wp_insert_post(array(
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_title' => 'Oko kustosa',
        'post_name' => 'oko-kustosa',
        'post_content' => 'Pogledaj umetninu dana i odgovori na četiri pitanja.',
        'comment_status' => 'closed',
        'ping_status' => 'closed',
    ), true);
    if (is_wp_error($id)) {
        wp_die(esc_html($id->get_error_message()));
    }
    update_option('cvjetan_oko_kustosa_page', $id, false);
    flush_rewrite_rules(false);
}
register_activation_hook(__FILE__, 'oko_install');

function oko_asset($file) {
    return plugins_url($file, __FILE__);
}

function oko_home() {
    return wp_parse_url(home_url('/'), PHP_URL_HOST) === 'cvjetan.dev' ? 'https://dnevneigre.rs/' : home_url('/');
}

function oko_template($template) {
    if (!oko_game_page()) {
        return $template;
    }
    remove_action('wp_head', 'rel_canonical');
    remove_action('wp_head', '_block_template_viewport_meta_tag', 0);
    return __DIR__ . '/templates/game.php';
}
add_filter('template_include', 'oko_template', 120);

add_action('template_redirect', static function () {
    if (oko_game_page()) {
        if (!defined('DONOTCACHEPAGE')) {
            define('DONOTCACHEPAGE', true);
        }
        nocache_headers();
    }
});

add_action('wp_enqueue_scripts', static function () {
    if (!oko_game_page()) {
        return;
    }
    wp_enqueue_style('oko-game', oko_asset('assets/game.css'), array(), OKO_VERSION);
    wp_enqueue_script('oko-game', oko_asset('assets/game.js'), array(), OKO_VERSION, true);
});

function oko_trim_theme_assets() {
    if (!oko_game_page()) {
        return;
    }
    foreach (array(wp_styles(), wp_scripts()) as $registry) {
        foreach ($registry->queue as $handle) {
            $src = $registry->registered[$handle]->src ?? '';
            if (!preg_match('~/(?:themes|plugins/(?:elementor|astra-addon|header-footer-elementor|ultimate-elementor))/~', (string) $src)
                && !preg_match('/^(?:astra|ast-|elementor|uae|uael|hfe|ehf)/', $handle)
                && !in_array($handle, array('global-styles', 'classic-theme-styles', 'wp-block-library'), true)) {
                continue;
            }
            $registry->dequeue($handle);
        }
    }
}
add_action('wp_enqueue_scripts', 'oko_trim_theme_assets', PHP_INT_MAX);
add_action('wp_print_styles', 'oko_trim_theme_assets', 0);
add_action('wp_print_scripts', 'oko_trim_theme_assets', 0);
add_action('wp_print_footer_scripts', 'oko_trim_theme_assets', 0);

function oko_preserve_asset($tag, $handle) {
    return $handle === 'oko-game' ? '<!--noptimize-->' . $tag . '<!--/noptimize-->' : $tag;
}
add_filter('script_loader_tag', 'oko_preserve_asset', 10, 2);
add_filter('style_loader_tag', 'oko_preserve_asset', 10, 2);

function oko_logo() {
    echo '<span class="oko-brand-mark" aria-hidden="true"><img width="49" height="46" src="' . esc_url(oko_asset('assets/logo.png')) . '" alt=""></span><span class="oko-wordmark">Oko<br>kustosa</span>';
}

function oko_register_in_catalogue($games) {
    $id = (int) get_option('cvjetan_oko_kustosa_page');
    if ($id && get_post_status($id) === 'publish') {
        $games['oko-kustosa'] = array(
            'name' => 'Oko kustosa',
            'url' => get_permalink($id),
            'description' => 'Pogodi naziv, autora, godinu i umetnički pravac ili motiv slike dana.',
            'symbol' => '◈',
            'category' => 'kvizovi',
        );
    }
    return $games;
}
add_filter('dnevne_igre_native_games', 'oko_register_in_catalogue');

add_filter('dnevne_igre_native_page', static function ($managed) {
    return $managed || oko_game_page();
});
