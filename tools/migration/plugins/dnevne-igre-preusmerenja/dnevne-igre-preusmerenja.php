<?php
/**
 * Plugin Name: Dnevne igre – stare adrese
 * Description: Preusmerava stare adrese autorskih igara na dnevneigre.rs.
 * Version: 1.0.4
 * Requires PHP: 7.4
 */

defined('ABSPATH') || exit;

register_activation_hook(__FILE__, static function () {
    if (function_exists('wp_cache_clear_cache')) {
        wp_cache_clear_cache();
    }
});

add_action('template_redirect', static function () {
    if (wp_parse_url(home_url('/'), PHP_URL_HOST) !== 'cvjetan.dev'
        || !in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', array('GET', 'HEAD'), true)) {
        return;
    }
    $views = array('home' => '', 'games' => 'igre/', 'district' => 'okruzi/', 'municipality' => 'opstine/',
        'city' => 'gradovi/', 'river' => 'reke/', 'mountain' => 'planine/', 'library' => 'baza-znanja/',
        'ranking' => 'rang-lista/', 'login' => 'prijava/', 'account' => 'nalog/', 'privacy' => 'politika-privatnosti/');
    $paths = array('/oko-kustosa/' => '/oko-kustosa/', '/dnevne-igrice/' => '/', '/dnevne-igre/' => '/');
    foreach ($views as $view => $slug) {
        $paths['/srbija-na-dlanu/' . $slug] = '/srbija-na-dlanu/'
            . ($view === 'games' ? '' : $slug);
    }
    $path = trailingslashit((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
    if ($path === '/' && isset($_GET['page_id']) && is_page()) {
        $id = get_queried_object_id();
        $view = get_post_meta($id, '_snd_app_view', true);
        if (is_string($view) && isset($views[$view])) {
            $path = '/srbija-na-dlanu/' . $views[$view];
        } elseif ($id === (int) get_option('cvjetan_oko_kustosa_page')) {
            $path = '/oko-kustosa/';
        } elseif ($id === (int) get_option('dnevne_igrice_page_id')) {
            $path = '/dnevne-igrice/';
        }
    }
    if (!isset($paths[$path])) {
        return;
    }
    $new_path = $paths[$path];
    $origin = 'https://dnevneigre.rs';
    if (($_GET['prenos'] ?? '') === '1') {
        nocache_headers();
        header('X-Robots-Tag: noindex, nofollow', true);
        header('Content-Type: text/html; charset=UTF-8', true);
        $target = $new_path === '/oko-kustosa/' ? 'oko-kustosa' : ($new_path === '/' ? 'catalogue' : 'srbija-na-dlanu');
        echo '<!doctype html><html lang="sr-Latn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Prenos napretka | Dnevne igre</title></head><body><p id="di-transfer" data-target="' . esc_attr($target) . '">Prenos napretka na Dnevne igre…</p><a href="' . esc_url($origin . $new_path) . '">Nastavi na dnevneigre.rs</a><script src="' . esc_url(plugins_url('transfer.js', __FILE__)) . '" defer></script></body></html>';
        exit;
    }
    $query = array();
    foreach (array('lang','mode','date','tip','objekat','okrug','opstina','podela','grad','pretraga','board',
        'period','game','rank_date','rank_month','rank_page','oblast','sliv','sort','snd_theme') as $key) {
        if (isset($_GET[$key]) && is_string($_GET[$key])) {
            $query[$key] = sanitize_text_field(wp_unslash($_GET[$key]));
        }
    }
    if ($new_path === '/srbija-na-dlanu/prijava/' && ($_GET['action'] ?? '') === 'rp') {
        $query['mode'] = 'lost';
    }
    wp_redirect(add_query_arg($query, $origin . $new_path), 301, 'Dnevne igre');
    exit;
}, -2);

add_filter('slim_seo_sitemap_post_ignore', static function ($ignore, $post) {
    if (wp_parse_url(home_url('/'), PHP_URL_HOST) !== 'cvjetan.dev' || $post->post_type !== 'page') {
        return $ignore;
    }
    return $ignore || (bool) get_post_meta($post->ID, '_snd_app_view', true)
        || (int) $post->ID === (int) get_option('cvjetan_oko_kustosa_page')
        || (int) $post->ID === (int) get_option('dnevne_igrice_page_id');
}, 10, 2);
