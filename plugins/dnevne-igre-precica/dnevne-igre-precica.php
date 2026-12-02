<?php
/**
 * Plugin Name: Dnevne igre – prečica
 * Description: Zajednička prečica do kataloga i animacija po završetku autorskih igara.
 * Version: 1.0.2
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: Đorđe Cvjetan
 */
defined('ABSPATH') || exit;

function di_shortcut_assets() {
    if (is_feed() || is_embed()) {
        return;
    }
    wp_enqueue_style('di-shortcut', plugins_url('assets/shortcut.css', __FILE__), array(), '1.0.2');
    wp_enqueue_script('di-shortcut', plugins_url('assets/shortcut.js', __FILE__), array(), '1.0.2', true);
}
add_action('wp_enqueue_scripts', 'di_shortcut_assets');

add_action('wp_footer', static function () {
    if (!wp_style_is('di-shortcut', 'enqueued') && !wp_style_is('di-shortcut', 'done')) {
        return;
    }
    $url = 'https://dnevneigre.rs/#katalog';
    ?>
    <aside class="di-shortcut" data-di-shortcut aria-label="Dnevne igre">
        <a class="di-shortcut-link" href="<?php echo esc_url($url); ?>" aria-label="Dnevne igre">
            <span class="di-shortcut-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span class="di-shortcut-caption" aria-hidden="true">Dnevne igre</span>
            <svg class="di-shortcut-arrow" aria-hidden="true" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12 12 4m-6 0h6v6"/></svg>
        </a>
        <span class="di-shortcut-sparks" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
        <span class="di-shortcut-status" role="status"></span>
    </aside>
    <?php
}, 5);
