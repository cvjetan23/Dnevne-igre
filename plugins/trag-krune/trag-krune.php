<?php
/**
 * Plugin Name: Trag krune
 * Description: Dnevni kviz o srpskim vladarima, njihovim portretima i vladavini.
 * Version: 1.4.2
 * Requires at least: 6.4
 * Requires PHP: 7.4
 */

defined('ABSPATH') || exit;

const TK_VERSION = '1.4.2';
const TK_SLUG = 'trag-krune';
const TK_PAGE = 'trag_krune_page_id';
const TK_STATUS = 'dnevne_igrice_native_game_status_trag-krune';
const TK_TITLE = 'Trag krune – kviz o srpskim vladarima';
const TK_DESCRIPTION = 'Pogodi srpskog vladara sa istorijskog portreta i odgovori na još četiri pitanja o njemu. Svakog dana novi izazov u Tragu krune.';

require_once __DIR__ . '/includes/daily.php';
require_once __DIR__ . '/includes/content.php';
if (is_admin()) {
    require_once __DIR__ . '/includes/admin-content.php';
}

function tk_asset($file) {
    return plugins_url('assets/' . $file, __FILE__);
}

function tk_page_id() {
    $id = (int) get_option(TK_PAGE);
    return $id && get_post_meta($id, '_tk_game', true) ? $id : 0;
}

register_activation_hook(__FILE__, static function () {
    if (!tk_page_id()) {
        $existing = get_page_by_path(TK_SLUG);
        if ($existing && !get_post_meta($existing->ID, '_tk_game', true)) {
            wp_die('Adresa /trag-krune/ već je u upotrebi. Postojeća stranica je sačuvana.', 'Trag krune', array('back_link'=>true));
        }
        $id = $existing ? $existing->ID : wp_insert_post(array(
            'post_type'=>'page',
            'post_name'=>TK_SLUG,
            'post_title'=>'Trag krune',
            'post_status'=>'publish',
            'post_content'=>TK_DESCRIPTION,
            'comment_status'=>'closed',
            'ping_status'=>'closed',
            'meta_input'=>array('_tk_game'=>1),
        ), true);
        if (is_wp_error($id) || !$id) {
            wp_die('Stranica za Trag krune nije mogla da se kreira.', 'Trag krune', array('back_link'=>true));
        }
        update_option(TK_PAGE, $id, false);
    }
    $id = tk_page_id();
    if (get_post_meta($id, '_tk_deactivated', true) && get_post_status($id) === 'draft') {
        wp_update_post(array('ID'=>$id, 'post_status'=>'publish'));
        delete_post_meta($id, '_tk_deactivated');
    }
    add_option(TK_STATUS, 'inactive', '', false);
    TK_Daily::install();
    TK_Content::install();
});

register_deactivation_hook(__FILE__, static function () {
    wp_clear_scheduled_hook('tk_daily_cleanup');
    $id = tk_page_id();
    if ($id && get_post_status($id) === 'publish') {
        update_post_meta($id, '_tk_deactivated', 1);
        wp_update_post(array('ID'=>$id, 'post_status'=>'draft'));
    }
});

add_action('admin_init', static function () {
    if (current_user_can('manage_options')) {
        if (!TK_Daily::ready()) {
            TK_Daily::install();
        }
        TK_Content::install();
    }
});

function tk_public_playable() {
    return TK_Daily::ready() && class_exists('DI_Game_Hub') && DI_Game_Hub::status(TK_SLUG) === 'active';
}

add_filter('dnevne_igre_native_games', static function ($games) {
    $id = tk_page_id();
    if ($id && get_post_status($id) === 'publish') {
        $games[TK_SLUG] = array(
            'name'=>'Trag krune', 'description'=>TK_DESCRIPTION, 'url'=>get_permalink($id),
            'page_id'=>$id, 'category'=>'istorija', 'rest_namespace'=>TK_Daily::NS,
            'admin_pages'=>array('tk-content'=>'Vladari i pitanja', 'tk-game-preview'=>'Probna partija'),
        );
    }
    return $games;
});

function tk_allowed_status($value) {
    return $value === 'active' && !TK_Daily::ready() ? 'test' : $value;
}
add_filter('pre_update_option_' . TK_STATUS, 'tk_allowed_status');
add_filter('option_' . TK_STATUS, 'tk_allowed_status');

function tk_is_page() {
    $id = tk_page_id();
    return $id && is_page($id);
}
add_filter('dnevne_igre_native_page', static function ($managed) {
    return $managed || tk_is_page();
});

add_action('template_redirect', static function () {
    if (!tk_is_page()) {
        return;
    }
    if (!defined('DONOTCACHEPAGE')) {
        define('DONOTCACHEPAGE', true);
    }
    nocache_headers();
    if (!tk_public_playable()) {
        $GLOBALS['wp_query']->set_404();
        status_header(404);
        header('X-Robots-Tag: noindex, follow', true);
        return;
    }
    TK_Daily::browser(true);
}, -1);

add_filter('template_include', static function ($template) {
    return tk_is_page() ? __DIR__ . '/templates/page.php' : $template;
}, 125);

function tk_preview_url() {
    return add_query_arg('action', 'tk_preview', admin_url('admin-post.php'));
}

add_action('admin_menu', static function () {
    $parent = post_type_exists('di_game') ? 'edit.php?post_type=di_game' : 'tools.php';
    add_submenu_page($parent, 'Trag krune – pregled', 'Trag krune – pregled', 'manage_options', 'tk-game-preview', static function () {
        ?>
        <div class="wrap">
            <h1>Trag krune</h1>
            <p>Otvori današnji izazov. Probna partija čuva se odvojeno od javne igre i analitike.</p>
            <p><a class="button button-primary" target="_blank" rel="noopener" href="<?php echo esc_url(tk_preview_url()); ?>">Otvori pregled igre</a>
                <a class="button" href="<?php echo esc_url(TK_Admin_Content::url()); ?>">Vladari i pitanja</a>
                <?php if (class_exists('DI_Game_Hub')) : ?>
                    <a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=di_game&page=dnevne-igrice-nase-igre&tab=obrazac')); ?>">Obrazac za novu igru</a>
                <?php endif; ?>
            </p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" target="_blank" rel="noopener">
                <input type="hidden" name="action" value="tk_reset_preview">
                <?php wp_nonce_field('tk_reset_preview'); ?>
                <button type="submit" class="button">Pokreni probnu partiju iz početka</button>
            </form>
        </div>
        <?php
    });
});

add_filter('plugin_action_links_' . plugin_basename(__FILE__), static function ($links) {
    if (current_user_can('manage_options')) {
        array_unshift($links, '<a target="_blank" rel="noopener" href="' . esc_url(tk_preview_url()) . '">Pregled igre</a>');
    }
    return $links;
});

add_action('admin_post_tk_preview', static function () {
    if (!current_user_can('manage_options')) {
        wp_die('Pregled je dostupan administratorima.', 'Trag krune', array('response'=>403));
    }
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow', true);
    header('Content-Type: text/html; charset=UTF-8');
    $preview = true;
    require __DIR__ . '/templates/page.php';
    exit;
});
