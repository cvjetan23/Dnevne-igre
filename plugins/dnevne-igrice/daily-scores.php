<?php
defined('ABSPATH') || exit;

final class DI_Daily_Scores {

    private static function score($value) {
        return (is_int($value) || is_string($value)) && preg_match('/^(?:0|[1-9][0-9]?|100)$/D', (string) $value)
            ? (int) $value : null;
    }

    private static function vuk_actor() {
        if (class_exists('DI_Players') && class_exists('VV_Game')) return VV_Game::actor(false);
        $sign = static function ($value) { return hash_hmac('sha256', $value, wp_salt('auth')); };
        if (get_current_user_id()) {
            return $sign('vv:user:' . get_current_user_id());
        }
        $cookie = $_COOKIE[VV_Game::COOKIE] ?? '';
        if (is_string($cookie) && preg_match('/^([a-f0-9]{48})\.([a-f0-9]{64})$/D', $cookie, $parts)
            && hash_equals($sign('vv:cookie:' . $parts[1]), $parts[2])) {
            return $sign('vv:guest:' . $parts[1]);
        }
        return '';
    }

    private static function entries($game, $day) {
        global $wpdb;
        if ($game['source'] === 'geografija' && class_exists('SND_Analytics') && SND_Analytics::ready()) {
            $table = SND_Analytics::games_table();
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT game_id, actor_hash, details FROM $table
                 WHERE played_on=%s AND kind=%s AND mode='daily' AND stage='complete'
                 ORDER BY completed_at ASC, id ASC", $day, $game['kind']
            ), ARRAY_A);
            $entries = array();
            foreach ((array) $rows as $row) {
                $details = json_decode($row['details'], true);
                $score = self::score($details['points']['total'] ?? null);
                if ($score !== null) {
                    $actor = $row['actor_hash'] ?: $row['game_id'];
                    // A replay on the same account or browser keeps its first completed score.
                    if (!isset($entries[$actor])) {
                        $entries[$actor] = $score;
                    }
                }
            }
            return array($entries, SND_Analytics::actor(get_current_user_id()));
        }
        if ($game['source'] === 'vukov-vez' && class_exists('VV_Store') && class_exists('VV_Game') && (int) get_option('vv_schema') > 0) {
            $table = VV_Store::table('players');
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT actor, score FROM $table WHERE day=%s AND completed_at IS NOT NULL AND score BETWEEN 0 AND 100", $day
            ), ARRAY_A);
            return array(array_column((array) $rows, 'score', 'actor'), self::vuk_actor());
        }
        if ($game['rest_namespace'] === 'oko-kustosa/v1' && (int) get_option(DI_Game_Stats::SCHEMA) >= DI_Game_Stats::VERSION) {
            $table = DI_Game_Stats::table();
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT round_key, points FROM $table
                 WHERE game_key='oko-kustosa' AND played_on=%s AND finished=1 AND points BETWEEN 0 AND 100", $day
            ), ARRAY_A);
            return array(array_column((array) $rows, 'points', 'round_key'), DI_Game_Stats::oko_key($day));
        }
        return array(array(), '');
    }

    public static function response($request) {
        $slug = $request->get_param('game');
        $day = $request->get_param('day');
        $score = self::score($request->get_param('score'));
        $games = DI_Game_Hub::games();
        $today = DI_Game_Stats::today();
        if (dnevne_igrice_is_legacy_site() || !is_string($slug) || !isset($games[$slug]) || DI_Game_Hub::status($slug) !== 'active') {
            return new WP_Error('di_scores_unavailable', 'Rezultati nisu dostupni.', array('status'=>404));
        }
        if ($score === null || !is_string($day) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $day, $parts)
            || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
            || $day > $today->format('Y-m-d') || $day < $today->modify('-7 days')->format('Y-m-d')) {
            return new WP_Error('di_scores_input', 'Izaberi važeći dnevni rezultat.', array('status'=>400));
        }
        list($entries, $own) = self::entries($games[$slug], $day);
        $response = new WP_REST_Response(self::summarize($entries, $own, $score));
        $response->header('Cache-Control', 'private, no-store, max-age=0');
        return $response;
    }

    public static function actors_with_points($slug, $day) {
        if ((int) get_option(DI_Game_Stats::SCHEMA) < DI_Game_Stats::VERSION) {
            return array();
        }
        global $wpdb;
        $table = DI_Game_Stats::table();
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT round_key, points FROM $table
             WHERE game_key=%s AND played_on=%s AND finished=1",
            $slug, $day
        ), ARRAY_A);
        return array_column((array) $rows, 'points', 'round_key');
    }

    public static function summarize($entries, $own, $score) {
        $bins = array_fill(0, 10, 0);
        $sum = $below = $others = $count = 0;
        foreach ($entries as $actor=>$value) {
            $points = self::score($value);
            if ($points === null) {
                continue;
            }
            ++$count;
            $sum += $points;
            ++$bins[min(9, intdiv($points, 10))];
            if ($actor !== $own) {
                ++$others;
                if ($points < $score) {
                    ++$below;
                }
            }
        }
        return array(
            'count'=>$count, 'average'=>$count ? round($sum / $count, 1) : null,
            'histogram'=>$bins, 'compared'=>$others, 'lower'=>$below,
            'percent'=>$others ? floor(100 * $below / $others) : null,
        );
    }

    public static function enqueue_chart() {
        wp_enqueue_style('di-daily-scores', plugins_url('assets/daily-scores.css', __FILE__), array(), DNEVNE_IGRICE_VERSION);
        wp_enqueue_script('di-daily-scores', plugins_url('assets/daily-scores.js', __FILE__), array(), DNEVNE_IGRICE_VERSION, true);
    }

    private static function language() {
        return class_exists('SND_I18n') ? SND_I18n::lang() : 'sr';
    }

    private static function copy($language) {
        $translations = array(
            'sr'=>array('Rezultati dana','Raspodela poena','Poeni','Osvojio si više poena od {percent}% ostalih igrača.','Još se prikupljaju rezultati za poređenje.','Poređenje rezultata trenutno nije dostupno.','Raspon poena','Tvoj raspon','Pokušaj ponovo','Demo tabela','Izmišljeni igrači i poeni za primer. Zvanična rang lista i dnevna statistika prikazuju stvarne partije.','Primer izazova','Nadimak','Poeni','Probaj današnji izazov','Odigraj partiju i probaj da prestigneš demo skor.'),
            'en'=>array('Daily results','Score distribution','Points','You scored higher than {percent}% of the other players.','More results are needed for a comparison.','Score comparison is temporarily unavailable.','Score range','Your range','Try again','Demo table','These players and scores are fictional. Official rankings and daily stats use real rounds.','Example challenge','Nickname','Points','Play today’s challenge','Play a round and see if you can beat a demo score.'),
            'de'=>array('Tagesergebnisse','Punkteverteilung','Punkte','Du hast mehr Punkte erzielt als {percent} % der anderen Spieler.','Für einen Vergleich werden noch weitere Ergebnisse gesammelt.','Der Ergebnisvergleich ist vorübergehend nicht verfügbar.','Punktebereich','Dein Bereich','Erneut versuchen','Demo-Tabelle','Die Namen und Punkte sind erfunden. Die offizielle Rangliste und Tagesstatistik verwenden echte Partien.','Beispielaufgabe','Spitzname','Punkte','Spiele die heutige Aufgabe','Spiele eine Runde und versuche, ein Demo-Ergebnis zu übertreffen.'),
            'ru'=>array('Результаты дня','Распределение баллов','Баллы','Вы набрали больше очков, чем {percent}% других игроков.','Для сравнения нужно больше результатов.','Сравнение результатов временно недоступно.','Диапазон баллов','Ваш диапазон','Повторить','Пример таблицы','Имена и баллы вымышлены. В рейтинге и дневной статистике учитываются реальные партии.','Пример задания','Псевдоним','Баллы','Играть в задание дня','Сыграйте партию и попробуйте превзойти демонстрационный результат.'),
        );
        return array_combine(array('title','distribution','points','better','early','unavailable','range','ownRange','retry','demo','demo_note','demo_challenge','player','demo_points','play','demo_prompt'),
            $translations[$language] ?? $translations['sr']);
    }

    public static function assets() {
        if (dnevne_igrice_is_legacy_site()) {
            return;
        }
        $view = class_exists('SND_Site') ? SND_Site::view() : '';
        if ($view === 'ranking') {
            wp_enqueue_style('di-daily-scores', plugins_url('assets/daily-scores.css', __FILE__), array(), DNEVNE_IGRICE_VERSION);
            return;
        }
        $slug = DI_Game_Hub::geographic_games()[$view][0] ?? '';
        $handle = $slug ? 'snd-game' : '';
        if (!$slug && is_page()) {
            foreach (array('oko-kustosa'=>'oko-game','vukov-vez'=>'vv-game') as $key=>$native_handle) {
                if (get_queried_object_id() === (DI_Game_Hub::games()[$key]['page_id'] ?? 0)) {
                    $slug = $key;
                    $handle = $native_handle;
                    break;
                }
            }
        }
        if (!$slug || DI_Game_Hub::status($slug) !== 'active') {
            return;
        }
        $language = $view ? self::language() : 'sr';
        self::enqueue_chart();
        wp_add_inline_script('di-daily-scores', 'window.diDailyScores=' . wp_json_encode(array(
            'endpoint'=>rest_url('dnevne-igre/v1/daily-scores'), 'game'=>$slug, 'language'=>$language,
            'labels'=>self::copy($language), 'nonce'=>is_user_logged_in() ? wp_create_nonce('wp_rest') : '',
        ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';', 'before');
        $native = wp_scripts()->registered[$handle] ?? null;
        if ($native) {
            $native->deps[] = 'di-daily-scores';
        }
    }


}

add_action('rest_api_init', static function () {
    register_rest_route('dnevne-igre/v1', '/daily-scores', array(
        'methods'=>'GET', 'permission_callback'=>'__return_true', 'callback'=>array('DI_Daily_Scores','response'),
    ));
});
add_action('wp_enqueue_scripts', array('DI_Daily_Scores','assets'), 100);
