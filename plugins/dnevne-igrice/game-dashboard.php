<?php
defined('ABSPATH') || exit;

final class DI_Game_Dashboard {
    const SLUG = 'dnevne-igrice-nase-igre';

    public static function register() {
        if (dnevne_igrice_is_legacy_site()) {
            return;
        }
        $screen = add_submenu_page(DI_Game_Admin::PARENT, 'Naše igre', 'Naše igre', 'manage_options', self::SLUG, array(__CLASS__, 'render'), 0);
        add_action('load-' . $screen, static function () {
            self::styles();
            if (($_GET['tab'] ?? '') === 'redosled') {
                wp_enqueue_script('di-catalogue-order', plugins_url('assets/catalogue-order.js', __FILE__),
                    array('jquery-ui-sortable', 'jquery-touch-punch'), DNEVNE_IGRICE_VERSION, true);
            }
        });
    }

    public static function styles() {
        wp_enqueue_style('di-game-dashboard', plugins_url('assets/game-dashboard.css', __FILE__), array(), DNEVNE_IGRICE_VERSION);
    }

    private static function url($args = array()) {
        return add_query_arg(array('post_type'=>'di_game', 'page'=>self::SLUG) + $args, admin_url('edit.php'));
    }

    public static function game_url($slug, $days = 7, $args = array()) {
        return self::url(array('tab'=>'igra', 'game'=>$slug, 'days'=>$days) + $args);
    }

    public static function period($value) {
        return is_scalar($value) && in_array((string) $value, array('1','7','30','90'), true) ? (int) $value : 7;
    }

    public static function save() {
        if (!current_user_can('manage_options') || dnevne_igrice_is_legacy_site()) {
            wp_die('Nedovoljne dozvole.', '', array('response'=>403));
        }
        $game = isset($_POST['game']) && is_string($_POST['game']) ? sanitize_key(wp_unslash($_POST['game'])) : '';
        check_admin_referer('di_save_game_status_' . $game);
        $status = isset($_POST['status']) && is_string($_POST['status']) ? sanitize_key(wp_unslash($_POST['status'])) : '';
        $games = DI_Game_Hub::games();
        if (!isset($games[$game], DI_Game_Hub::STATUSES[$status])) {
            wp_die('Nepoznata igra ili status.', '', array('response'=>400));
        }
        if ($status !== DI_Game_Hub::status($game)) {
            update_option(DI_Game_Hub::STATUS_OPTION . '_' . $game, $status, false);
            clean_post_cache($games[$game]['page_id']);
            do_action('dnevne_igrice_game_status_changed', $game, $status);
        }
        wp_safe_redirect(self::game_url($game, self::period($_POST['days'] ?? null), array('saved'=>$game)) . '#di-game-settings');
        exit;
    }

    public static function save_catalogue_order() {
        if (!current_user_can('manage_options') || dnevne_igrice_is_legacy_site()) {
            wp_die('Nedovoljne dozvole.', '', array('response'=>403));
        }
        check_admin_referer('di_save_catalogue_order');
        $input = is_string($_POST['catalogue_order'] ?? null) ? wp_unslash($_POST['catalogue_order']) : '';
        $submitted = json_decode($input);
        if (!is_array($submitted) || !$submitted || array_filter($submitted, 'is_string') !== $submitted) {
            wp_die('Neispravan raspored igara.', '', array('response'=>400));
        }
        $key = 'di_catalogue_order_lock';
        $lease = DI_Account_Lock::acquire($key);
        $result = 'busy';
        if ($lease) {
            try {
                $saved = dnevne_igrice_catalogue_order();
                $visible = array_map('strval', array_column(dnevne_igrice_sort_catalogue(dnevne_igrice_games(), $saved), 'id'));
                $next = dnevne_igrice_merge_catalogue_order($saved, $submitted, $visible);
                $revision = $_POST['order_revision'] ?? '';
                if (!array_intersect($submitted, $visible) || ($next !== $saved && $revision !== self::order_revision($saved))) {
                    $result = 'stale';
                } elseif ($saved === $next) {
                    $result = 'saved';
                } elseif (update_option(DNEVNE_IGRICE_CATALOGUE_ORDER_OPTION, $next, false)) {
                    clean_post_cache(dnevne_igrice_page_id());
                    $result = 'saved';
                } else {
                    $result = 'error';
                }
            } finally {
                DI_Account_Lock::release($key, $lease);
            }
        }
        wp_safe_redirect(self::url(array('tab'=>'redosled', 'result'=>$result)));
        exit;
    }

    private static function order_revision($order) {
        return hash('sha256', wp_json_encode($order));
    }

    public static function navigation($tab) {
        $links = array(
            'igra'=>array('Igre i analitika', self::url()),
            'klikovi'=>array('Klikovi iz kataloga', self::url(array('tab'=>'klikovi'))),
            'redosled'=>array('Redosled kataloga', self::url(array('tab'=>'redosled'))),
            'obrazac'=>array('Obrazac za novu igru', self::url(array('tab'=>'obrazac'))),
        );
        $accounts = DI_Game_Admin::page_url(DI_Game_Admin::ACCOUNTS);
        if ($accounts) { $links['nalozi'] = array('Nalozi', $accounts); }
        echo '<nav class="di-admin-tabs" aria-label="Dnevne igre">';
        foreach ($links as $key=>list($label, $url)) {
            printf('<a href="%s"%s>%s</a>', esc_url($url), $key === $tab ? ' aria-current="page"' : '', esc_html($label));
        }
        echo '</nav>';
    }

    public static function render() {
        if (!current_user_can('manage_options')) { return; }
        $tab = is_string($_GET['tab'] ?? null) ? sanitize_key(wp_unslash($_GET['tab'])) : '';
        ?>
        <div class="wrap di-admin-hub">
            <header class="di-admin-hero">
                <div class="di-admin-heading">
                    <img src="<?php echo esc_url(plugins_url('assets/favicon.png', __FILE__)); ?>" alt="" width="46" height="46">
                    <div><h1>Naše igre</h1><p>Analitika, sadržaj i podešavanja igara.</p></div>
                </div>
            </header>
            <hr class="wp-header-end">
            <?php
            self::navigation(in_array($tab, array('klikovi', 'redosled', 'obrazac'), true) ? $tab : 'igra');
            if ($tab === 'obrazac') {
                require __DIR__ . '/game-guide.php';
            } elseif ($tab === 'klikovi') {
                self::render_catalogue();
            } elseif ($tab === 'redosled') {
                self::render_catalogue_order();
            } else {
                self::render_games();
            } ?>
        </div>
        <?php
    }

    private static function render_catalogue_order() {
        $saved = dnevne_igrice_catalogue_order();
        $games = dnevne_igrice_sort_catalogue(dnevne_igrice_games(), $saved);
        $ids = array_map('strval', array_column($games, 'id'));
        $result = is_string($_GET['result'] ?? null) ? $_GET['result'] : '';
        $errors = array(
            'stale' => 'Raspored se promenio dok si ga uređivao. Prikazan je trenutno sačuvani raspored.',
            'busy' => 'Drugi prozor upravo čuva raspored. Pokušaj ponovo.',
            'error' => 'WordPress nije uspeo da sačuva raspored. Pokušaj ponovo.',
        );
        ?>
        <?php if ($result === 'saved') : ?>
            <p class="di-admin-notice" role="status">Raspored kataloga je sačuvan.</p>
        <?php elseif (isset($errors[$result])) : ?>
            <div class="notice notice-error" role="alert"><p><?php echo esc_html($errors[$result]); ?></p></div>
        <?php endif; ?>
        <div class="di-admin-details">
            <section aria-labelledby="di-catalogue-order-title">
                <h2 id="di-catalogue-order-title">Podrazumevani redosled kataloga</h2>
                <?php if ($games) : ?>
                    <p>Prevuci igre ili upiši poziciju i potvrdi Enterom. Sačuvani raspored važi za „Podrazumevano“ u katalogu.</p>
                    <form class="di-catalogue-order" data-di-catalogue-order action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                        <input type="hidden" name="action" value="di_save_catalogue_order">
                        <input type="hidden" name="catalogue_order" value="<?php echo esc_attr(wp_json_encode($ids)); ?>">
                        <input type="hidden" name="order_revision" value="<?php echo esc_attr(self::order_revision($saved)); ?>">
                        <?php wp_nonce_field('di_save_catalogue_order'); ?>
                        <div class="di-order-toolbar">
                            <label for="di-order-search">Pronađi igru</label>
                            <input id="di-order-search" type="search" autocomplete="off" data-order-search disabled>
                            <button class="button" type="button" data-order-find disabled>Pronađi</button>
                            <button class="button di-order-save" type="submit" data-order-save disabled>Sačuvaj raspored</button>
                        </div>
                        <p class="di-order-status" role="status" data-order-status></p>
                        <ol class="di-order-list" aria-label="Raspored igara" data-order-list>
                        <?php foreach ($games as $index=>$game) : ?>
                            <li class="di-order-item" data-order-id="<?php echo esc_attr($game['id']); ?>">
                                <span class="dashicons dashicons-menu di-order-handle" title="Prevuci igru" aria-hidden="true"></span>
                                <div class="di-order-game">
                                    <strong data-order-name><?php echo esc_html($game['name']); ?></strong>
                                    <?php if (($game['provider'] ?? '') && $game['provider'] !== $game['name']) : ?>
                                        <small><?php echo esc_html($game['provider']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <input type="number" min="1" max="<?php echo esc_attr(count($games)); ?>" step="1"
                                    value="<?php echo esc_attr($index + 1); ?>" inputmode="numeric" enterkeyhint="done" data-order-position
                                    aria-label="<?php echo esc_attr('Pozicija igre ' . $game['name']); ?>" disabled>
                            </li>
                        <?php endforeach; ?>
                        </ol>
                        <noscript><p>Uključi JavaScript da bi menjao raspored.</p></noscript>
                    </form>
                <?php else : ?>
                    <p>Katalog je prazan. Igre možeš dodati pod „Sve igre“.</p>
                <?php endif; ?>
            </section>
        </div>
        <?php
    }

    private static function render_filter($days, $search = null, $slug = null, $games = array()) {
        $catalogue = $search !== null;
        $periods = array(1=>'Danas', 7=>'Poslednjih 7 dana', 30=>'Poslednjih 30 dana');
        if (!$catalogue) { $periods[90] = 'Poslednjih 90 dana'; }
        ?>
        <form class="di-admin-filter" action="<?php echo esc_url(admin_url('edit.php')); ?>" method="get">
            <input type="hidden" name="post_type" value="di_game">
            <input type="hidden" name="page" value="<?php echo esc_attr(self::SLUG); ?>">
            <?php if ($catalogue) : ?>
                <input type="hidden" name="tab" value="klikovi">
                <div class="di-filter-field">
                    <label for="di-catalogue-search">Igra ili autor</label>
                    <input id="di-catalogue-search" type="search" name="igra" value="<?php echo esc_attr($search); ?>">
                </div>
            <?php endif; ?>
            <?php if ($slug !== null) : ?>
                <input type="hidden" name="tab" value="igra">
                <div class="di-filter-field">
                    <label for="di-report-game">Igra</label>
                    <select id="di-report-game" name="game">
                        <option value="">Sve naše igre</option>
                        <?php foreach ($games as $key=>$game) : ?>
                            <option value="<?php echo esc_attr($key); ?>"<?php selected($slug, $key); ?>><?php echo esc_html($game['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="di-filter-field">
                <label for="di-stats-days">Period</label>
                <select id="di-stats-days" name="days">
                    <?php foreach ($periods as $value=>$label) : ?>
                        <option value="<?php echo esc_attr($value); ?>"<?php selected($days, $value); ?>><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="button" type="submit">Prikaži</button>
        </form>
        <?php
    }

    private static function render_catalogue() {
        $days = min(DI_Catalogue_Clicks::RETENTION_DAYS, self::period($_GET['days'] ?? null));
        $search = is_string($_GET['igra'] ?? null) ? sanitize_text_field(wp_unslash($_GET['igra'])) : '';
        $games = DI_Catalogue_Clicks::games();
        if ($search !== '') {
            $needle = remove_accents($search);
            $games = array_filter($games, static function ($game) use ($needle) {
                return stripos(remove_accents($game['name'] . ' ' . $game['provider']), $needle) !== false;
            });
        }
        $report = DI_Catalogue_Clicks::report($games, $days);
        $metrics = $report['games'];
        uasort($games, static function ($a, $b) use ($metrics) {
            $left = $metrics[$a['id']] ?? null;
            $right = $metrics[$b['id']] ?? null;
            return (($right->visitors ?? 0) <=> ($left->visitors ?? 0))
                ?: (($right->clicks ?? 0) <=> ($left->clicks ?? 0))
                ?: strcasecmp(remove_accents($a['name']), remove_accents($b['name']));
        });
        $per_page = 20;
        $last = max(1, (int) ceil(count($games) / $per_page));
        $current = is_scalar($_GET['strana'] ?? null) ? min($last, max(1, (int) $_GET['strana'])) : 1;
        $visible = array_slice($games, ($current - 1) * $per_page, $per_page);
        $args = array('tab'=>'klikovi', 'days'=>$days, 'igra'=>$search);
        self::render_filter($days, $search);
        ?>
        <?php if (!DI_Catalogue_Clicks::ready()) : ?>
            <p class="di-admin-notice" role="status">Statistika kataloga se još priprema. Osveži ovaj pregled za trenutak.</p>
        <?php endif; ?>
        <dl class="di-admin-totals">
            <div><dt>Ukupno klikova</dt><dd><?php echo esc_html(number_format_i18n($report['clicks'])); ?></dd></div>
            <div><dt>Različiti pregledači</dt><dd><?php echo esc_html(number_format_i18n($report['visitors'])); ?></dd></div>
        </dl>
        <p class="di-admin-explainer">Ponavljanja ulaze u ukupne klikove. Za svaku igru pregledač se broji jednom u izabranom periodu. Obuhvaćene su kartice kataloga i dugme „Zaigraj nasumično“. Za otvaranja i partije naših igara pogledaj karticu „Igre i analitika“.</p>
        <div class="di-admin-table-wrap" tabindex="0" role="region" aria-label="Klikovi po igri">
            <table class="di-admin-table di-catalogue-table">
                <caption class="screen-reader-text">Klikovi iz kataloga po igri</caption>
                <thead><tr><th scope="col">Igra</th><th scope="col">Pregledači</th><th scope="col">Klikovi</th></tr></thead>
                <tbody>
                <?php foreach ($visible as $game) : $item = $metrics[$game['id']] ?? null; ?>
                    <tr>
                        <th scope="row"><span class="di-admin-game-name"><?php echo esc_html($game['name']); ?></span>
                            <span class="di-admin-game-description"><?php echo esc_html($game['provider']); ?></span></th>
                        <td><?php echo esc_html(number_format_i18n((int) ($item->visitors ?? 0))); ?></td>
                        <td><?php echo esc_html(number_format_i18n((int) ($item->clicks ?? 0))); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$visible) : ?><tr><td colspan="3">Nema igara za ovaj izbor.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($last > 1) : ?>
            <nav class="di-admin-pager" aria-label="Stranice sa igrama">
                <?php if ($current > 1) : ?><a class="button" rel="prev" href="<?php echo esc_url(self::url($args + array('strana'=>$current - 1))); ?>">Prethodna</a><?php endif; ?>
                <span><?php echo esc_html(sprintf('Strana %d od %d', $current, $last)); ?></span>
                <?php if ($current < $last) : ?><a class="button" rel="next" href="<?php echo esc_url(self::url($args + array('strana'=>$current + 1))); ?>">Sledeća</a><?php endif; ?>
            </nav>
        <?php endif;
    }

    private static function render_games() {
        $games = DI_Game_Hub::games();
        $days = self::period($_GET['days'] ?? null);
        $slug = is_string($_GET['game'] ?? null) ? sanitize_key(wp_unslash($_GET['game'])) : '';
        $game = $games[$slug] ?? null;
        $saved = is_string($_GET['saved'] ?? null) ? sanitize_key(wp_unslash($_GET['saved'])) : '';
        if ($game && $saved === $slug) {
            $label = DI_Game_Hub::STATUSES[DI_Game_Hub::status($slug)];
            echo '<p class="di-admin-notice" role="status">' . esc_html(sprintf('Status igre „%s“ je sačuvan. Trenutno je „%s“.', $game['name'], $label)) . '</p>';
        }
        self::render_filter($days, null, $game ? $slug : '', $games);
        if ($game) {
            DI_Game_Reports::game($slug, $game, $days);
            DI_Game_Admin::settings($slug, $game, $days);
        } else {
            DI_Game_Reports::overview($games, $days);
        }
    }

}

add_action('admin_menu', array('DI_Game_Dashboard','register'));
add_action('admin_post_di_save_game_status', array('DI_Game_Dashboard','save'));
add_action('admin_post_di_save_catalogue_order', array('DI_Game_Dashboard','save_catalogue_order'));
// Initialize the management page and tables after updating an already active plugin.
add_action('admin_init', static function () {
    if (current_user_can('manage_options') && !dnevne_igrice_is_legacy_site()
        && (DI_Game_Hub::public_directory_exists() || !DI_Catalogue_Clicks::ready() || !DI_Game_Analytics::ready()
            || (int) get_option(DI_Game_Stats::SCHEMA) < DI_Game_Stats::VERSION
            || get_option(DI_Game_Hub::STATUS_OPTION, null) === null)) {
        DI_Game_Hub::install((bool) dnevne_igrice_page_id());
    }
});
