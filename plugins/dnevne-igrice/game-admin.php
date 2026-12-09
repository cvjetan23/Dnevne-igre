<?php
defined('ABSPATH') || exit;

final class DI_Game_Admin {
    const PARENT = 'edit.php?post_type=di_game';
    const ACCOUNTS = 'di-google-identity';

    private static function query($name) {
        return is_string($_GET[$name] ?? null) ? sanitize_key(wp_unslash($_GET[$name])) : '';
    }

    public static function page_url($page) {
        return html_entity_decode(menu_page_url($page, false), ENT_QUOTES, 'UTF-8');
    }

    public static function current_tool() {
        if (!current_user_can('manage_options') || dnevne_igrice_is_legacy_site()) { return array(); }
        $page = self::query('page');
        if ($page === self::ACCOUNTS) { return array('page'=>$page, 'game'=>''); }
        if ($page === '') { return array(); }
        $games = DI_Game_Hub::games();
        $requested = self::query('di_game_view');
        if (isset($games[$requested]['admin_pages'][$page])) { return array('page'=>$page, 'game'=>$requested); }
        foreach ($games as $slug=>$game) {
            if (isset($game['admin_pages'][$page])) { return array('page'=>$page, 'game'=>$slug); }
        }
        return array();
    }

    public static function hide_duplicate_menu_items() {
        if (!current_user_can('manage_options') || dnevne_igrice_is_legacy_site()) { return; }
        $tools = array(self::ACCOUNTS=>true);
        foreach (DI_Game_Hub::games() as $game) { $tools += $game['admin_pages']; }
        // WordPress has already checked the original routes and loaded their screen hooks.
        foreach ($tools as $page=>$label) {
            remove_menu_page($page);
            remove_submenu_page(self::PARENT, $page);
        }
    }

    public static function parent_file($parent) {
        return self::current_tool() ? self::PARENT : $parent;
    }

    public static function submenu_file($submenu) {
        return self::current_tool() ? DI_Game_Dashboard::SLUG : $submenu;
    }

    public static function enqueue() {
        if (self::current_tool()) { DI_Game_Dashboard::styles(); }
    }

    private static function tool_links($slug, $game, $current = '') {
        if (!$game['admin_pages']) { return; }
        echo '<nav class="di-game-tool-links" aria-label="Alati za uređivanje igre">';
        foreach ($game['admin_pages'] as $page=>$label) {
            $url = self::page_url($page);
            if (!$url) { continue; }
            if ($game['source'] === 'geografija') { $url = add_query_arg('di_game_view', $slug, $url); }
            printf('<a class="button%s" href="%s"%s>%s</a>',
                $page === $current ? ' di-tool-current' : '',
                esc_url($url),
                $page === $current ? ' aria-current="page"' : '',
                esc_html($label)
            );
        }
        echo '</nav>';
    }

    public static function header() {
        $tool = self::current_tool();
        if (!$tool) { return; }
        $slug = $tool['game'];
        $game = DI_Game_Hub::games()[$slug] ?? null;
        echo '<div class="wrap di-admin-hub di-workspace-tools">';
        DI_Game_Dashboard::navigation($slug ? 'igra' : 'nalozi');
        if ($game) {
            echo '<div class="di-game-tool-heading"><a href="' . esc_url(DI_Game_Dashboard::game_url($slug)) . '">← Pregled igre</a>';
            echo '<strong>' . esc_html($game['source'] === 'geografija' ? 'Srbija na dlanu' : $game['name']) . '</strong></div>';
            self::tool_links($slug, $game, $tool['page']);
        }
        echo '</div>';
    }

    public static function settings($slug, $game, $days) {
        $status = DI_Game_Hub::status($slug);
        $edit_url = get_edit_post_link($game['page_id'], 'raw');
        ?>
        <section id="di-game-settings" class="di-game-settings" aria-labelledby="di-game-settings-title">
            <h2 id="di-game-settings-title">Podešavanja igre</h2>
            <div class="di-game-settings-grid">
                <div>
                    <h3>Status objave</h3>
                    <form class="di-admin-status" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                        <input type="hidden" name="action" value="di_save_game_status">
                        <input type="hidden" name="game" value="<?php echo esc_attr($slug); ?>">
                        <input type="hidden" name="days" value="<?php echo esc_attr($days); ?>">
                        <?php wp_nonce_field('di_save_game_status_' . $slug); ?>
                        <label class="screen-reader-text" for="di-game-status-option"><?php echo esc_html('Status igre ' . $game['name']); ?></label>
                        <select name="status" id="di-game-status-option" data-status="<?php echo esc_attr($status); ?>">
                            <?php foreach (DI_Game_Hub::STATUSES as $value=>$label) : ?>
                                <option value="<?php echo esc_attr($value); ?>"<?php selected($status, $value); ?>><?php echo esc_html($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="button button-primary">Sačuvaj status</button>
                    </form>
                    <p class="description">Aktivna igra se prikazuje u katalogu. Status „U testiranju“ omogućava administratorski pregled gde ga igra podržava.</p>
                </div>
                <div>
                    <h3>Stranica i rezultati</h3>
                    <p class="di-admin-path"><?php echo esc_html(wp_parse_url($game['url'], PHP_URL_PATH)); ?></p>
                    <div class="di-game-tool-links">
                        <?php if ($edit_url) : ?><a class="button" href="<?php echo esc_url($edit_url); ?>">Uredi WP stranicu</a><?php endif; ?>
                        <?php if ($status === 'active') : ?><a class="button" href="<?php echo esc_url(add_query_arg('igra', $slug, DI_Accounts::url('ranking'))); ?>">Rang-lista</a><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if ($game['admin_pages']) : ?>
                <h3><?php echo esc_html($game['source'] === 'geografija' ? 'Alati Srbije na dlanu · za svih pet igara' : 'Sadržaj i alati'); ?></h3>
                <?php self::tool_links($slug, $game); ?>
            <?php endif; ?>
        </section>
        <?php
    }
}

add_action('admin_head', array('DI_Game_Admin','hide_duplicate_menu_items'));
add_action('admin_enqueue_scripts', array('DI_Game_Admin','enqueue'));
add_action('all_admin_notices', array('DI_Game_Admin','header'), 5);
add_filter('parent_file', array('DI_Game_Admin','parent_file'));
add_filter('submenu_file', array('DI_Game_Admin','submenu_file'));
