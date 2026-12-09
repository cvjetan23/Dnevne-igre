<?php
defined('ABSPATH') || exit;

final class DI_Game_Analytics {
    const SCHEMA = 'di_game_analytics_schema';
    const SINCE = 'di_game_analytics_started_on';
    const RETENTION_DAYS = 90;

    private static function table($type) {
        global $wpdb;
        return $wpdb->prefix . ($type === 'openings' ? 'di_game_openings' : 'di_game_play');
    }

    public static function ready() {
        return (int) get_option(self::SCHEMA) === 1;
    }

    public static function install() {
        if (self::ready()) { return; }
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $collate = $wpdb->get_charset_collate();
        $openings = self::table('openings');
        $play = self::table('play');
        dbDelta("CREATE TABLE $openings (
            open_key char(64) NOT NULL,
            game_key varchar(64) NOT NULL,
            visitor_key char(64) NOT NULL,
            opened_on date NOT NULL,
            PRIMARY KEY  (open_key),
            KEY day_game_visitor (opened_on,game_key,visitor_key)
        ) $collate;");
        dbDelta("CREATE TABLE $play (
            game_key varchar(64) NOT NULL,
            round_key char(64) NOT NULL,
            played_on date NOT NULL,
            finished tinyint(1) unsigned NOT NULL DEFAULT 0,
            points smallint unsigned DEFAULT NULL,
            PRIMARY KEY  (game_key,round_key),
            KEY day_game (played_on,game_key)
        ) $collate;");
        if ($wpdb->get_var("SHOW COLUMNS FROM $openings LIKE 'open_key'") === 'open_key'
            && $wpdb->get_var("SHOW COLUMNS FROM $play LIKE 'round_key'") === 'round_key') {
            add_option(self::SINCE, DI_Game_Stats::today()->format('Y-m-d'), '', false);
            update_option(self::SCHEMA, 1, false);
        }
    }

    private static function eligible($slug) {
        $game = DI_Game_Hub::games()[$slug] ?? null;
        return self::ready() && !dnevne_igrice_is_legacy_site() && $game && DI_Game_Hub::status($slug) === 'active'
            && ($game['source'] !== 'geografija' || SND_Settings::get('analytics_enabled'));
    }

    public static function opted_out() {
        return ($_SERVER['HTTP_DNT'] ?? '') === '1' || ($_SERVER['HTTP_SEC_GPC'] ?? '') === '1';
    }

    public static function register() {
        if (dnevne_igrice_is_legacy_site()) { return; }
        register_rest_route('dnevne-igre/v1', '/game-opening', array(
            'methods' => WP_REST_Server::CREATABLE,
            'callback' => array(__CLASS__, 'record_opening'),
            'permission_callback' => array('DI_Catalogue_Clicks', 'allow_origin'),
        ));
    }

    public static function record_opening($request) {
        $accepted = new WP_REST_Response(null, 204, array('Cache-Control'=>'private, no-store'));
        if (self::opted_out() || $request->get_header('dnt') === '1' || $request->get_header('sec-gpc') === '1') {
            return $accepted;
        }
        if (!$request->is_json_content_type() || strlen($request->get_body()) > 512) {
            return new WP_Error('di_opening_invalid', 'Neispravan zahtev.', array('status'=>400));
        }
        $data = $request->get_json_params();
        $game = $data['game'] ?? null;
        $visitor = $data['visitor'] ?? null;
        $opening = $data['opening'] ?? null;
        if (!is_string($game) || !preg_match('/^[a-z0-9-]{1,64}$/D', $game)
            || !is_string($visitor) || !preg_match('/^[a-f0-9]{32}$/D', $visitor)
            || !is_string($opening) || !preg_match('/^[a-f0-9]{32}$/D', $opening)) {
            return new WP_Error('di_opening_invalid', 'Neispravni podaci o otvaranju.', array('status'=>400));
        }
        if (!self::eligible($game)) { return $accepted; }
        if (!DI_Account_Rate::allow('di-game-opening', 60, MINUTE_IN_SECONDS, $visitor, 1800)) {
            return new WP_Error('di_opening_rate', 'Previše zahteva.', array('status'=>429));
        }
        global $wpdb;
        $table = self::table('openings');
        $salt = wp_salt('nonce');
        $key = hash_hmac('sha256', 'di-opening:' . $game . ':' . $visitor . ':' . $opening, $salt);
        $browser = hash_hmac('sha256', 'di-game-browser:' . $visitor, $salt);
        $day = DI_Game_Stats::today()->format('Y-m-d');
        $saved = $wpdb->query($wpdb->prepare(
            "INSERT IGNORE INTO $table (open_key,game_key,visitor_key,opened_on) VALUES (%s,%s,%s,%s)",
            $key, $game, $browser, $day
        ));
        return $saved === false ? new WP_Error('di_opening_storage', 'Otvaranje nije sačuvano.', array('status'=>503)) : $accepted;
    }

    /** Advisory telemetry for a persisted move in a public daily round. The first confirmed score wins. */
    public static function record_play($game, $round, $day, $finished, $points = null) {
        if (self::opted_out() || !self::eligible($game) || !is_string($round) || $round === '' || strlen($round) > 128
            || !is_string($day) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $day, $parts)
            || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            return;
        }
        $today = DI_Game_Stats::today();
        if ($day < get_option(self::SINCE) || $day < $today->modify('-1 day')->format('Y-m-d') || $day > $today->format('Y-m-d')) {
            return;
        }
        global $wpdb;
        $table = self::table('play');
        $key = hash_hmac('sha256', 'di-game-play:' . $game . ':' . $day . ':' . $round, wp_salt('auth'));
        if ($finished && is_int($points) && $points >= 0 && $points <= 100) {
            $wpdb->query($wpdb->prepare(
                "INSERT INTO $table (game_key,round_key,played_on,finished,points) VALUES (%s,%s,%s,1,%d)
                ON DUPLICATE KEY UPDATE finished=1, points=COALESCE(points,VALUES(points))",
                $game, $key, $day, $points
            ));
        } elseif ($finished) {
            $wpdb->query($wpdb->prepare(
                "INSERT INTO $table (game_key,round_key,played_on,finished) VALUES (%s,%s,%s,1)
                ON DUPLICATE KEY UPDATE finished=1", $game, $key, $day
            ));
        } else {
            $wpdb->query($wpdb->prepare(
                "INSERT IGNORE INTO $table (game_key,round_key,played_on) VALUES (%s,%s,%s)", $game, $key, $day
            ));
        }
    }

    public static function assets() {
        if (dnevne_igrice_is_legacy_site() || self::opted_out() || !is_page() || is_preview()) { return; }
        $game_id = get_queried_object_id();
        $slug = '';
        foreach (DI_Game_Hub::games() as $key=>$game) {
            if ($game['page_id'] !== $game_id || !self::eligible($key)) { continue; }
            if ($key === 'pod-kljucem' && function_exists('pk_preview') && pk_preview()) { return; }
            if ($game['source'] === 'geografija' && !SND_Analytics::enabled(get_current_user_id())) { return; }
            $slug = $key;
            break;
        }
        if (!$slug && $game_id !== dnevne_igrice_page_id()) { return; }
        wp_enqueue_script('di-game-analytics', plugins_url('assets/game-analytics.js', __FILE__), array(), DNEVNE_IGRICE_VERSION, true);
        wp_add_inline_script('di-game-analytics', 'window.diActivityConfig=' . wp_json_encode(array(
            'visitorDays'=>DI_Catalogue_Clicks::RETENTION_DAYS,
            'game'=>$slug,
            'openingUrl'=>$slug ? rest_url('dnevne-igre/v1/game-opening') : '',
        ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';', 'before');
    }

    public static function report($days, $game = '', $by_day = false) {
        if (!self::ready()) { return array(); }
        global $wpdb;
        $today = DI_Game_Stats::today();
        $from = $today->modify('-' . (max(1, min(self::RETENTION_DAYS, (int) $days)) - 1) . ' days')->format('Y-m-d');
        $to = $today->format('Y-m-d');
        $game_filter = $game ? $wpdb->prepare(' AND game_key=%s', $game) : '';
        $openings = self::table('openings');
        $play = self::table('play');
        $opening_group = $by_day ? 'opened_on' : 'game_key';
        $play_group = $by_day ? 'played_on' : 'game_key';
        $views = $wpdb->get_results($wpdb->prepare(
            "SELECT $opening_group, COUNT(*) AS openings, COUNT(DISTINCT visitor_key) AS browsers
             FROM $openings WHERE opened_on BETWEEN %s AND %s $game_filter GROUP BY $opening_group", $from, $to
        ), OBJECT_K) ?: array();
        $rounds = $wpdb->get_results($wpdb->prepare(
            "SELECT $play_group, COUNT(*) AS started, SUM(finished) AS finished, SUM(points) AS points, COUNT(points) AS scored
             FROM $play WHERE played_on BETWEEN %s AND %s $game_filter GROUP BY $play_group", $from, $to
        ), OBJECT_K) ?: array();
        $result = array();
        foreach (array_unique(array_merge(array_keys($views), array_keys($rounds))) as $key) {
            $result[$key] = array(
                'openings'=>(int) ($views[$key]->openings ?? 0), 'browsers'=>(int) ($views[$key]->browsers ?? 0),
                'started'=>(int) ($rounds[$key]->started ?? 0), 'finished'=>(int) ($rounds[$key]->finished ?? 0),
                'points'=>(int) ($rounds[$key]->points ?? 0), 'scored'=>(int) ($rounds[$key]->scored ?? 0),
            );
        }
        return $result;
    }

    public static function cleanup() {
        if (!self::ready()) { return; }
        global $wpdb;
        $cutoff = DI_Game_Stats::today()->modify('-' . (self::RETENTION_DAYS - 1) . ' days')->format('Y-m-d');
        $wpdb->query($wpdb->prepare('DELETE FROM ' . self::table('openings') . ' WHERE opened_on < %s', $cutoff));
        $wpdb->query($wpdb->prepare('DELETE FROM ' . self::table('play') . ' WHERE played_on < %s', $cutoff));
    }

    public static function privacy_notice($content) {
        if (!self::ready() || !is_privacy_policy() || !in_the_loop() || !is_main_query()) { return $content; }
        return $content . '<h2>Zbirna statistika domaćih igara</h2><p>Da bismo videli koliko se igre otvaraju i igraju, čuvamo datum, oznaku igre i heširanu oznaku otvaranja, pregledača ili partije. Za dnevne partije beležimo prihvaćen potez, završetak i zbir poena. Ovi zapisi čuvaju se do 90 dana i koriste za zbirni prikaz u administraciji. Koristimo istu nasumičnu oznaku pregledača kao u katalogu, sa rokom od 30 dana od poslednje merene aktivnosti. Ova analitika poštuje Global Privacy Control i Do Not Track. Napredak, rezultati na nalogu i rang-liste imaju svoja pravila čuvanja.</p>';
    }
}

add_action('rest_api_init', array('DI_Game_Analytics','register'));
add_action('dnevne_igre_daily_round_activity', array('DI_Game_Analytics','record_play'), 10, 5);
add_action('dnevne_igrice_rounds_cleanup', array('DI_Game_Analytics','cleanup'));
add_action('wp_footer', array('DI_Game_Analytics','assets'), 5);
add_filter('the_content', array('DI_Game_Analytics','privacy_notice'));
