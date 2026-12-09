<?php
defined('ABSPATH') || exit;

final class DI_Catalogue_Clicks {
    const SCHEMA = 'dnevne_igrice_catalogue_clicks_schema';
    const RETENTION_DAYS = 30;
    const ROUTE = '/dnevne-igre/v1/catalogue-click';
    const POPULARITY_CACHE = 'di_catalogue_popularity';

    private static function table() {
        global $wpdb;
        return $wpdb->prefix . 'di_catalogue_clicks';
    }

    public static function ready() {
        return (int) get_option(self::SCHEMA) === 1;
    }

    public static function install() {
        if (self::ready()) { return; }
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $table = self::table();
        $collate = $wpdb->get_charset_collate();
        dbDelta("CREATE TABLE $table (
            click_key char(64) NOT NULL,
            game_key varchar(80) NOT NULL,
            visitor_key char(64) NOT NULL,
            clicked_on date NOT NULL,
            PRIMARY KEY  (click_key),
            KEY day_game_visitor (clicked_on,game_key,visitor_key)
        ) $collate;");
        if ($wpdb->get_var("SHOW COLUMNS FROM $table LIKE 'click_key'") === 'click_key') {
            update_option(self::SCHEMA, 1, false);
        }
    }

    public static function games() {
        $games = array_filter(dnevne_igrice_games(), static function ($game) {
            return $game['status'] !== 'nedostupno' && !empty($game['url']);
        });
        return array_column($games, null, 'id');
    }

    public static function routes() {
        if (dnevne_igrice_is_legacy_site()) { return; }
        register_rest_route('dnevne-igre/v1', '/catalogue-click', array(
            'methods' => WP_REST_Server::CREATABLE,
            'callback' => array(__CLASS__, 'record'),
            'permission_callback' => array(__CLASS__, 'allow_origin'),
        ));
    }

    public static function allow_origin($request) {
        $origin = (string) $request->get_header('origin');
        $site = (string) $request->get_header('sec-fetch-site');
        if (($site !== '' && $site !== 'same-origin') ||
            ($origin === '' ? $site !== 'same-origin' : $origin !== DI_Google_Identity::origin())) {
            return new WP_Error('di_catalogue_origin', 'Zahtev mora da potiče sa ovog sajta.', array('status' => 403));
        }
        return true;
    }

    private static function accepted() {
        return new WP_REST_Response(null, 204, array('Cache-Control' => 'private, no-store'));
    }

    public static function record($request) {
        if ($request->get_header('dnt') === '1' || $request->get_header('sec-gpc') === '1') {
            return self::accepted();
        }
        if (!self::ready()) {
            return new WP_Error('di_catalogue_storage', 'Statistika kataloga nije spremna.', array('status' => 503));
        }
        if (!$request->is_json_content_type() || strlen($request->get_body()) > 512) {
            return new WP_Error('di_catalogue_click', 'Neispravan zahtev.', array('status' => 400));
        }
        $data = $request->get_json_params();
        $game = $data['game'] ?? null;
        $visitor = $data['visitor'] ?? null;
        $click = $data['click'] ?? null;
        if (!is_string($game) || !preg_match('/^[a-z0-9-]{1,80}$/D', $game) ||
            !is_string($visitor) || !preg_match('/^[a-f0-9]{32}$/D', $visitor) ||
            !is_string($click) || !preg_match('/^[a-f0-9]{32}$/D', $click)) {
            return new WP_Error('di_catalogue_click', 'Neispravni podaci o kliku.', array('status' => 400));
        }
        if (!DI_Account_Rate::allow('di-catalogue-click', 90, MINUTE_IN_SECONDS, $visitor, 1200)) {
            return new WP_Error('di_catalogue_rate', 'Previše zahteva.', array('status' => 429));
        }
        if (!isset(self::games()[$game])) {
            return new WP_Error('di_catalogue_game', 'Igra nije dostupna u katalogu.', array('status' => 404));
        }
        global $wpdb;
        $table = self::table();
        $salt = wp_salt('nonce');
        $visitor_key = hash_hmac('sha256', 'di-catalogue-visitor:' . $visitor, $salt);
        $click_key = hash_hmac('sha256', 'di-catalogue-click:' . $game . ':' . $visitor . ':' . $click, $salt);
        $day = DI_Game_Stats::today()->format('Y-m-d');
        $saved = $wpdb->query($wpdb->prepare(
            "INSERT IGNORE INTO $table (click_key,game_key,visitor_key,clicked_on) VALUES (%s,%s,%s,%s)",
            $click_key, $game, $visitor_key, $day
        ));
        return $saved === false ? new WP_Error('di_catalogue_storage', 'Klik nije sačuvan.', array('status' => 503)) : self::accepted();
    }

    public static function report($games, $days) {
        $summary = array('games' => array(), 'clicks' => 0, 'visitors' => 0);
        if (!$games || !self::ready()) { return $summary; }
        global $wpdb;
        $table = self::table();
        $days = max(1, min(self::RETENTION_DAYS, (int) $days));
        $today = DI_Game_Stats::today();
        $dates = array($today->modify('-' . ($days - 1) . ' days')->format('Y-m-d'), $today->format('Y-m-d'));
        $ids = implode(',', array_fill(0, count($games), '%s'));
        $where = $wpdb->prepare("clicked_on BETWEEN %s AND %s AND game_key IN ($ids)", array_merge($dates, array_keys($games)));
        $summary['games'] = $wpdb->get_results(
            "SELECT game_key, COUNT(*) AS clicks, COUNT(DISTINCT visitor_key) AS visitors FROM $table
            WHERE $where GROUP BY game_key", OBJECT_K
        ) ?: array();
        $summary['clicks'] = array_sum(array_column($summary['games'], 'clicks'));
        $summary['visitors'] = (int) $wpdb->get_var("SELECT COUNT(DISTINCT visitor_key) FROM $table WHERE $where");
        return $summary;
    }

    private static function popularity($games) {
        if (!self::ready()) { return array(); }

        $day = DI_Game_Stats::today()->format('Y-m-d');
        $cached = get_transient(self::POPULARITY_CACHE);
        if (($cached['day'] ?? '') === $day && is_array($cached['games'] ?? null)) {
            return $cached['games'];
        }

        $metrics = self::report(array_column($games, null, 'id'), 7)['games'];
        set_transient(self::POPULARITY_CACHE, array('day' => $day, 'games' => $metrics), 10 * MINUTE_IN_SECONDS);
        return $metrics;
    }

    public static function ranks($games) {
        if (!$games) { return array(); }
        $metrics = self::popularity($games);
        $ids = array_column($games, 'id');
        $positions = array_flip($ids);
        usort($ids, static function ($a, $b) use ($metrics, $positions) {
            return (($metrics[$b]->visitors ?? 0) <=> ($metrics[$a]->visitors ?? 0))
                ?: ($positions[$a] <=> $positions[$b]);
        });
        return array_flip($ids);
    }

    public static function cleanup() {
        if (!self::ready()) { return; }
        global $wpdb;
        $table = self::table();
        $date = DI_Game_Stats::today()->modify('-' . (self::RETENTION_DAYS - 1) . ' days')->format('Y-m-d');
        $wpdb->query($wpdb->prepare("DELETE FROM $table WHERE clicked_on < %s", $date));
    }

    public static function privacy_notice($content) {
        if (!self::ready() || !is_privacy_policy() || !in_the_loop() || !is_main_query()) { return $content; }
        return $content . '<h2>Statistika klikova u katalogu</h2><p>Za statistiku otvaranja igara koristimo nasumičnu '
            . 'oznaku pregledača iz lokalne memorije koja važi 30 dana od poslednje merene aktivnosti. Čuvamo datum, oznaku igre i heširane oznake klika '
            . 'i pregledača do 30 dana. Brojevi se prikazuju zbirno u administraciji. Pregledači sa uključenim '
            . 'Global Privacy Control ili Do Not Track signalom preskaču ovo beleženje.</p>';
    }
}

add_action('rest_api_init', array('DI_Catalogue_Clicks', 'routes'));
add_action('dnevne_igrice_rounds_cleanup', array('DI_Catalogue_Clicks', 'cleanup'));
add_filter('the_content', array('DI_Catalogue_Clicks', 'privacy_notice'));
