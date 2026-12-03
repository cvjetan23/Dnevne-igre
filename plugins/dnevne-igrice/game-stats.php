<?php
defined('ABSPATH') || exit;

final class DI_Game_Stats {
    const COOKIE = 'di_oko_play';
    const SCHEMA = 'dnevne_igrice_rounds_schema';
    const VERSION = 2;
    const RETENTION_DAYS = 90;

    public static function table() {
        global $wpdb;
        return $wpdb->prefix . 'di_native_rounds';
    }

    public static function today() {
        return new DateTimeImmutable('today', new DateTimeZone('Europe/Belgrade'));
    }

    public static function install() {
        if ((int) get_option(self::SCHEMA) < self::VERSION) {
            global $wpdb;
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
            $table = self::table();
            $collate = $wpdb->get_charset_collate();
            dbDelta("CREATE TABLE $table (
                game_key varchar(64) NOT NULL,
                round_key char(64) NOT NULL,
                played_on date NOT NULL,
                finished tinyint(1) unsigned NOT NULL DEFAULT 0,
                points smallint unsigned DEFAULT NULL,
                PRIMARY KEY  (game_key,round_key),
                KEY game_day (game_key,played_on),
                KEY played_on (played_on)
            ) $collate;");
            if ($wpdb->get_var("SHOW COLUMNS FROM $table LIKE 'points'") === 'points') {
                update_option(self::SCHEMA, self::VERSION, false);
            }
        }
        if (!wp_next_scheduled('dnevne_igrice_rounds_cleanup')) {
            wp_schedule_event(time() + DAY_IN_SECONDS, 'daily', 'dnevne_igrice_rounds_cleanup');
        }
    }

    public static function cleanup() {
        if ((int) get_option(self::SCHEMA) < 1) {
            return;
        }
        global $wpdb;
        $table = self::table();
        $date = self::today()->modify('-' . self::RETENTION_DAYS . ' days')->format('Y-m-d');
        $wpdb->query($wpdb->prepare("DELETE FROM $table WHERE played_on < %s", $date));
    }

    public static function record($slug, $round_id, $day, $finished, $points = null) {
        $games = DI_Game_Hub::games();
        if (dnevne_igrice_is_legacy_site() || (int) get_option(self::SCHEMA) < 1 || !isset($games[$slug])
            || $games[$slug]['source'] !== 'hub' || DI_Game_Hub::status($slug) !== 'active'
            || !is_string($round_id) || $round_id === '' || strlen($round_id) > 128
            || !is_string($day) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $day, $parts)
            || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            return false;
        }
        global $wpdb;
        $table = self::table();
        $round = self::round_key($slug, $round_id, $day);
        if ($finished && is_int($points) && $points >= 0 && $points <= 100
            && (int) get_option(self::SCHEMA) >= self::VERSION) {
            $saved = $wpdb->query($wpdb->prepare(
                "INSERT IGNORE INTO $table (game_key,round_key,played_on,finished,points) VALUES (%s,%s,%s,1,%d)",
                $slug, $round, $day, $points
            ));
            return $saved !== false && ($saved || $wpdb->query($wpdb->prepare(
                "UPDATE $table SET finished=1, points=COALESCE(points,%d)
                 WHERE game_key=%s AND round_key=%s AND (finished=0 OR points IS NULL)",
                $points, $slug, $round
            )) !== false);
        }
        $saved = $wpdb->query($wpdb->prepare(
            "INSERT IGNORE INTO $table (game_key,round_key,played_on,finished) VALUES (%s,%s,%s,%d)",
            $slug, $round, $day, (int) $finished
        ));
        if ($saved === false) {
            return false;
        }
        if ($finished && !$saved) {
            return $wpdb->update($table, array('finished'=>1), array('game_key'=>$slug, 'round_key'=>$round, 'finished'=>0)) !== false;
        }
        return true;
    }

    public static function round_key($slug, $round, $day) {
        return hash_hmac('sha256', $slug . ':' . $day . ':' . $round, wp_salt('auth'));
    }

    public static function oko_key($day, $visitor = '') {
        $visitor = $visitor ?: self::visitor(false);
        return $visitor ? self::round_key('oko-kustosa', $visitor, $day) : '';
    }

    private static function visitor($create = true) {
        if (class_exists('OKO_Rounds')) return OKO_Rounds::identity($create);
        $cookie = $_COOKIE[self::COOKIE] ?? '';
        if (is_string($cookie) && preg_match('/^([a-f0-9]{32})\.([a-f0-9]{64})$/D', $cookie, $parts)
            && hash_equals(hash_hmac('sha256', 'di-oko:' . $parts[1], wp_salt('auth')), $parts[2])) {
            return $parts[1];
        }
        if (!$create || headers_sent()) {
            return '';
        }
        $visitor = bin2hex(random_bytes(16));
        $cookie = $visitor . '.' . hash_hmac('sha256', 'di-oko:' . $visitor, wp_salt('auth'));
        setcookie(self::COOKIE, $cookie, array(
            'expires'=>time() + 2 * DAY_IN_SECONDS, 'path'=>wp_parse_url(home_url('/'), PHP_URL_PATH) ?: '/',
            'secure'=>is_ssl(), 'httponly'=>true, 'samesite'=>'Lax',
        ));
        $_COOKIE[self::COOKIE] = $cookie;
        return $visitor;
    }

    public static function prepare_oko() {
        if (!dnevne_igrice_is_legacy_site() && (int) get_option(self::SCHEMA) >= 1
            && function_exists('oko_game_page') && oko_game_page()
            && DI_Game_Hub::status('oko-kustosa') === 'active') {
            self::visitor();
        }
    }

    public static function record_oko($response, $handler, $request) {
        if ($request->get_route() !== '/oko-kustosa/v1/odgovor' || $request->get_method() !== 'POST'
            || is_wp_error($response) || dnevne_igrice_is_legacy_site() || (int) get_option(self::SCHEMA) < 1
            || DI_Game_Hub::status('oko-kustosa') !== 'active') {
            return $response;
        }
        $result = rest_ensure_response($response);
        $data = $result->get_data();
        if ($result->get_status() < 300 && is_array($data)
            && (isset($data['value'], $data['points']) || isset($data['answers'], $data['score']))) {
            $visitor = self::visitor();
            if ($visitor !== '') {
                $day = $request->get_param('day');
                $finished = isset($data['answers'], $data['score']);
                if (self::record('oko-kustosa', $visitor, $day, $finished) && $finished
                    && (int) get_option(self::SCHEMA) >= self::VERSION && is_int($data['score'])
                    && $data['score'] >= 0 && $data['score'] <= 100) {
                    global $wpdb;
                    $table = self::table();
                    $wpdb->query($wpdb->prepare("UPDATE $table SET points=%d WHERE game_key='oko-kustosa' AND round_key=%s AND points IS NULL",
                        $data['score'], self::oko_key($day, $visitor)));
                }
            }
            $result->header('Cache-Control', 'private, no-store, max-age=0');
            return $result;
        }
        return $response;
    }

    public static function all($days) {
        global $wpdb;
        $from = self::today()->modify('-' . ($days - 1) . ' days')->format('Y-m-d');
        $today = self::today()->format('Y-m-d');
        $result = array();
        $games = DI_Game_Hub::games();
        if ((int) get_option(self::SCHEMA) >= 1) {
            $table = self::table();
            $result = $wpdb->get_results($wpdb->prepare(
                "SELECT game_key, COUNT(*) AS started, SUM(finished) AS finished FROM $table
                WHERE played_on >= %s AND played_on <= %s GROUP BY game_key", $from, $today
            ), OBJECT_K) ?: array();
        }
        if (isset($games['vukov-vez']) && class_exists('VV_Store') && (int) get_option('vv_schema') > 0) {
            $table = VV_Store::table('players');
            $result['vukov-vez'] = $wpdb->get_row($wpdb->prepare(
                "SELECT COUNT(*) AS started, SUM(CASE WHEN completed_at IS NOT NULL THEN 1 ELSE 0 END) AS finished
                FROM $table WHERE day >= %s AND day <= %s", $from, $today
            ));
        }
        if (class_exists('SND_Analytics') && SND_Analytics::ready()) {
            $table = SND_Analytics::games_table();
            $geographic = $wpdb->get_results($wpdb->prepare(
                "SELECT kind, COUNT(*) AS started, SUM(CASE WHEN stage = 'complete' THEN 1 ELSE 0 END) AS finished
                FROM $table WHERE played_on >= %s AND played_on <= %s GROUP BY kind", $from, $today
            ), OBJECT_K) ?: array();
            foreach (DI_Game_Hub::geographic_games() as $kind=>$game) {
                $result[$game[0]] = $geographic[$kind] ?? null;
            }
        }
        return $result;
    }
}

function dnevne_igrice_record_round($slug, $round_id, $date, $finished = false, $points = null) {
    return DI_Game_Stats::record($slug, $round_id, $date, $finished, $points);
}
add_action('template_redirect', array('DI_Game_Stats','prepare_oko'), 12);
add_action('dnevne_igrice_rounds_cleanup', array('DI_Game_Stats','cleanup'));
add_filter('rest_request_after_callbacks', array('DI_Game_Stats','record_oko'), 10, 3);

add_filter('the_content', static function ($content) {
    if (strpos($content,'di-privacy-version:')===false && is_privacy_policy() && in_the_loop() && is_main_query() && isset(DI_Game_Hub::games()['oko-kustosa'])) {
        $content .= '<h2>Analitika igre Oko kustosa</h2><p>Nasumična oznaka pregledača omogućava nastavak partije do 31 dan. Server čuva odgovore partije do 30 dana, a datum, status i skor za zbirnu analitiku do 90 dana. Rezultati povezani sa nalogom čuvaju se u privatnoj istoriji dok ne zatražiš brisanje. Poređenje rezultata prikazuje zbirne podatke bez imena igrača.</p>';
    }
    return $content;
});
