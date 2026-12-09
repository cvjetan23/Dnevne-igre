<?php
/**
 * Plugin Name: Vukov vez
 * Description: Dnevna igra spojnica sa starim srpskim rečima. Putanja: /vukov-vez/.
 * Version: 1.3.3
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: Đorđe Cvjetan
 * Text Domain: vukov-vez
 */
defined('ABSPATH') || exit;

define('VV_VERSION', '1.3.3');
define('VV_DIR', plugin_dir_path(__FILE__));
require VV_DIR . 'includes/store.php';
require VV_DIR . 'includes/game.php';
require VV_DIR . 'includes/seo.php';
require VV_DIR . 'includes/admin.php';

function vv_install() {
    VV_Store::install();
    $page = get_page_by_path('vukov-vez', OBJECT, 'page');
    $saved = get_post((int) get_option('vv_page_id') ?: -1);
    if (!$page && $saved && $saved->post_type === 'page' && $saved->post_status === 'trash') {
        // Respect an explicit removal and let the administrator restore the original.
        return;
    }
    if (!$page) {
        $id = wp_insert_post(array('post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Vukov vez',
            'post_name' => 'vukov-vez', 'post_content' => '[vukov_vez]', 'comment_status' => 'closed', 'ping_status' => 'closed'), true);
        if (is_wp_error($id)) {
            wp_die(esc_html($id->get_error_message()));
        }
    } else {
        $id = $page->ID;
    }
    update_option('vv_page_id', $id, false);
    update_option('vv_schema', 1, false);
    if (!wp_next_scheduled('vv_cleanup')) {
        wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'vv_cleanup');
    }
}
register_activation_hook(__FILE__, 'vv_install');
register_deactivation_hook(__FILE__, static function () { wp_clear_scheduled_hook('vv_cleanup'); });
add_action('vv_cleanup', array('VV_Store', 'cleanup'));
add_action('plugins_loaded', static function () {
    if ((int) get_option('vv_schema') !== 1 && is_admin() && current_user_can('activate_plugins')) {
        vv_install();
    }
});
add_action('rest_api_init', array('VV_Game', 'routes'));
add_action('delete_user', static function ($id) {
    global $wpdb;
    $wpdb->delete(VV_Store::table('players'), array('user_id' => $id), array('%d'));
});

function vv_is_page() {
    $id = (int) get_option('vv_page_id');
    return $id && is_page($id) && !is_feed() && !is_embed();
}

function vv_strings() {
    static $strings;
    if ($strings === null) {
        $strings = require VV_DIR . 'includes/labels.php';
    }
    return $strings;
}

function vv_asset($file) {
    return plugins_url('assets/' . $file, __FILE__);
}

function vv_url() {
    $id = (int) get_option('vv_page_id');
    $url = $id ? get_permalink($id) : home_url('/vukov-vez/');
    return $url;
}

add_filter('dnevne_igre_native_page', static function ($managed) { return $managed || vv_is_page(); });
add_filter('dnevne_igre_native_games', static function ($games) {
    $id = (int) get_option('vv_page_id');
    if ($id && get_post_status($id) === 'publish') {
        $games['vukov-vez'] = array('name' => 'Vukov vez', 'url' => get_permalink($id),
            'description' => 'Otkrij stare srpske reči i poveži ih sa njihovim značenjima.',
            'category' => 'reci', 'symbol' => '◇', 'admin_pages'=>array('vukov-vez'=>'Banka reči i dnevni setovi'));
    }
    return $games;
});
add_action('template_redirect', static function () {
    if (vv_is_page()) {
        if (!defined('DONOTCACHEPAGE')) {
            define('DONOTCACHEPAGE', true);
        }
        nocache_headers();
    }
    if (isset($_GET['rest_route']) && is_string($_GET['rest_route'])
        && strpos($_GET['rest_route'], '/' . VV_Game::NS . '/') === 0 && !defined('DONOTCACHEPAGE')) {
        define('DONOTCACHEPAGE', true);
    }
});
add_filter('template_include', static function ($template) {
    if (!vv_is_page()) {
        return $template;
    }
    remove_action('wp_head', 'rel_canonical');
    remove_action('wp_head', '_block_template_viewport_meta_tag', 0);
    return VV_DIR . 'templates/page.php';
}, 125);

function vv_enqueue() {
    wp_enqueue_style('vv-game', vv_asset('game.css'), array(), VV_VERSION);
    wp_enqueue_script('vv-game', vv_asset('game.js'), array(), VV_VERSION, true);
}
add_action('wp_enqueue_scripts', static function () {
    if (vv_is_page()) {
        vv_enqueue();
        return;
    }
    $page = get_queried_object();
    if ($page instanceof WP_Post && has_shortcode($page->post_content, 'vukov_vez')) {
        vv_enqueue();
    }
});
add_shortcode('vukov_vez', static function () {
    static $printed = false;
    if ($printed) {
        return '';
    }
    $printed = true;
    $labels = vv_strings();
    $t = static function ($key) use ($labels) { echo esc_html($labels[$key]); };
    ob_start();
    require VV_DIR . 'templates/game.php';
    return ob_get_clean();
});

function vv_trim_theme_assets() {
    if (!vv_is_page()) {
        return;
    }
    foreach (array(wp_styles(), wp_scripts()) as $registry) {
        foreach ($registry->queue as $handle) {
            $source = $registry->registered[$handle]->src ?? '';
            if (preg_match('~/(?:themes|plugins/(?:elementor|astra-addon|header-footer-elementor|ultimate-elementor))/~', $source)
                || preg_match('/^(?:astra|ast-|elementor|uae|hfe|ehf)/', $handle)
                || in_array($handle, array('global-styles', 'classic-theme-styles', 'wp-block-library'), true)) {
                $registry->dequeue($handle);
            }
        }
    }
}
add_action('wp_enqueue_scripts', 'vv_trim_theme_assets', PHP_INT_MAX);
add_action('wp_print_styles', 'vv_trim_theme_assets', 0);
add_action('wp_print_scripts', 'vv_trim_theme_assets', 0);
add_action('wp_print_footer_scripts', 'vv_trim_theme_assets', 0);
function vv_protect_assets($tag, $handle) {
    return $handle === 'vv-game' ? '<!--noptimize-->' . $tag . '<!--/noptimize-->' : $tag;
}
add_filter('style_loader_tag', 'vv_protect_assets', 10, 2);
add_filter('script_loader_tag', 'vv_protect_assets', 10, 2);
