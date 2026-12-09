<?php
defined('ABSPATH') || exit;

final class TK_Daily {
    const NS = 'trag-krune/v1';
    const COOKIE = 'tk_player';
    const PREVIEW_SEED = '_tk_preview_seed';
    const TOTAL = 5;
    const HINT_COST = 5;
    const RETENTION = 30;
    const SCHEMA = 'tk_daily_schema';

    private static function table($kind) {
        global $wpdb;
        return $wpdb->prefix . 'tk_' . $kind;
    }

    public static function ready() {
        return (int) get_option(self::SCHEMA, 0) >= 2;
    }

    public static function install() {
        if (!self::ready()) {
            global $wpdb;
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
            $days = self::table('days');
            $rounds = self::table('rounds');
            $charset = $wpdb->get_charset_collate();
            dbDelta("CREATE TABLE $days (
                day_key date NOT NULL,
                payload longtext NOT NULL,
                PRIMARY KEY  (day_key)
            ) $charset;");
            dbDelta("CREATE TABLE $rounds (
                day_key date NOT NULL,
                identity_key char(64) NOT NULL,
                question_no tinyint unsigned NOT NULL DEFAULT 0,
                answers varchar(32) NOT NULL DEFAULT '[]',
                hint_mask tinyint unsigned NOT NULL DEFAULT 0,
                revision tinyint unsigned NOT NULL DEFAULT 0,
                PRIMARY KEY  (day_key,identity_key)
            ) $charset;");
            if ($wpdb->get_var("SHOW COLUMNS FROM $days LIKE 'payload'") !== 'payload'
                || $wpdb->get_var("SHOW COLUMNS FROM $rounds LIKE 'hint_mask'") !== 'hint_mask') {
                return;
            }
            update_option(self::SCHEMA, 2, false);
        }
        if (!wp_next_scheduled('tk_daily_cleanup')) {
            wp_schedule_event(time() + DAY_IN_SECONDS, 'daily', 'tk_daily_cleanup');
        }
    }

    public static function cleanup() {
        if (!self::ready()) {
            return;
        }
        global $wpdb;
        $limit = self::today()->modify('-' . (self::RETENTION - 1) . ' days')->format('Y-m-d');
        foreach (array('rounds', 'days') as $kind) {
            $table = self::table($kind);
            $wpdb->query($wpdb->prepare("DELETE FROM $table WHERE day_key < %s", $limit));
        }
    }

    private static function today() {
        return new DateTimeImmutable('today', new DateTimeZone('Europe/Belgrade'));
    }

    private static function sign($value) {
        return hash_hmac('sha256', 'trag-krune:' . $value, wp_salt('auth'));
    }

    public static function browser($renew = false) {
        $cookie = $_COOKIE[self::COOKIE] ?? '';
        if (!is_user_logged_in() && class_exists('DI_Players') && is_string($cookie) && preg_match('/^([a-f0-9]{48})\./',$cookie,$retired) && DI_Players::guest_claimed('trag-krune',self::sign('guest:'.$retired[1]))) $cookie='';
        if (!is_string($cookie) || !preg_match('/^([a-f0-9]{48})\.([a-f0-9]{64})$/D', $cookie, $parts)
            || !hash_equals(self::sign('cookie:' . $parts[1]), $parts[2])) {
            if (!$renew) {
                return is_user_logged_in() && class_exists('DI_Players') ? DI_Players::identity('trag-krune') : '';
            }
            $id = bin2hex(random_bytes(24));
            $cookie = $id . '.' . self::sign('cookie:' . $id);
        } else {
            $id = $parts[1];
        }
        if ($renew) {
            setcookie(self::COOKIE, $cookie, array(
                'expires' => self::today()->modify('+' . (self::RETENTION + 1) . ' days')->getTimestamp(),
                'path' => wp_parse_url(home_url('/'), PHP_URL_PATH) ?: '/',
                'secure' => is_ssl() || wp_parse_url(home_url(), PHP_URL_SCHEME) === 'https',
                'httponly' => true,
                'samesite' => 'Lax',
            ));
            $_COOKIE[self::COOKIE] = $cookie;
        }
        $guest=self::sign('guest:' . $id);
        return class_exists('DI_Players') ? DI_Players::identity('trag-krune',$guest) : $guest;
    }

    public static function token() {
        $actor = self::browser();
        return $actor ? self::sign('request:' . $actor) : '';
    }

    public static function routes() {
        register_rest_route(self::NS, '/round', array(
            'methods' => WP_REST_Server::CREATABLE,
            'permission_callback' => array(__CLASS__, 'permit'),
            'callback' => array(__CLASS__, 'public_request'),
        ));
    }

    public static function permit($request) {
        if (!tk_public_playable()) {
            return self::error('unavailable', 'Dnevni izazov trenutno nije dostupan.', 404);
        }
        $token = self::token();
        $header = $request->get_header('X-Trag-Krune');
        if (!$request->is_json_content_type() || !$token || !is_string($header) || !hash_equals($token, $header)) {
            return self::error('session', 'Osveži stranicu i dozvoli kolačiće da bi igra sačuvala današnju partiju.', 403);
        }
        return true;
    }

    public static function public_request($request) {
        $result = self::play(self::browser(), $request->get_json_params(), false);
        $response = is_wp_error($result) ? rest_convert_error_to_response($result) : rest_ensure_response($result);
        $response->header('Cache-Control', 'private, no-store, max-age=0');
        $response->header('Vary', 'Cookie');
        return $response;
    }

    public static function preview_request() {
        nocache_headers();
        if (!current_user_can('manage_options') || !check_ajax_referer('tk_preview_round', '_ajax_nonce', false)) {
            wp_send_json_error(self::error('session', 'Osveži administratorski pregled.', 403), 403);
        }
        $input = isset($_POST['round_request']) && is_string($_POST['round_request'])
            ? json_decode(wp_unslash($_POST['round_request']), true) : null;
        $result = self::play(self::preview_actor(get_current_user_id()), $input, true);
        if (is_wp_error($result)) {
            wp_send_json_error($result, $result->get_error_data()['status']);
        }
        wp_send_json_success($result);
    }

    private static function preview_actor($user) {
        $seed = get_user_meta($user, self::PREVIEW_SEED, true);
        $day = self::today()->format('Y-m-d') . ':';
        $suffix = is_string($seed) && strpos($seed, $day) === 0 ? ':' . $seed : '';
        return self::sign('preview:' . $user . $suffix);
    }

    public static function reset_preview() {
        if (!current_user_can('manage_options')) {
            wp_die('Ponovni početak je dostupan administratorima.', 'Trag krune', array('response'=>403));
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            wp_die('Otvori administratorski pregled da ponovo započneš probnu partiju.', 'Trag krune', array('response'=>405));
        }
        check_admin_referer('tk_reset_preview');
        $seed = self::today()->format('Y-m-d') . ':' . wp_generate_uuid4();
        if (!update_user_meta(get_current_user_id(), self::PREVIEW_SEED, $seed)) {
            wp_die('Probna partija trenutno ne može da se pokrene iz početka.', 'Trag krune', array('response'=>503));
        }
        wp_safe_redirect(tk_preview_url(), 303);
        exit;
    }

    private static function error($code, $message, $status) {
        return new WP_Error('tk_' . $code, $message, array('status' => $status));
    }

    private static function edition($date) {
        global $wpdb;
        $table = self::table('days');
        $sql = $wpdb->prepare("SELECT payload FROM $table WHERE day_key = %s", $date);
        $stored = $wpdb->get_var($sql);
        if ($stored !== null) {
            return json_decode($stored, true);
        }

        $edition = TK_Content::for_date($date);
        if (!$edition || empty($edition['image_url'])) {
            return null;
        }
        array_unshift($edition['questions'], array(
            'Ko je vladar sa slike?', $edition['name'], $edition['decoys'], $edition['hint'], $edition['detail'],
        ));
        foreach ($edition['questions'] as &$question) {
            [$prompt, $correct, $decoys, $hint, $detail] = $question;
            $choices = array_merge(array($correct), $decoys);
            shuffle($choices);
            $question = array(
                'prompt' => $prompt, 'choices' => $choices, 'correct' => array_search($correct, $choices, true),
                'hint' => $hint, 'detail' => $detail,
            );
        }
        unset($question);
        $snapshot = wp_json_encode($edition, JSON_UNESCAPED_UNICODE);
        if (!$snapshot || $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $table (day_key,payload) VALUES (%s,%s)", $date, $snapshot)) === false) {
            return null;
        }
        return json_decode((string) $wpdb->get_var($sql), true);
    }

    private static function portrait($edition) {
        return array('url' => $edition['image_url'] ?? tk_asset('portreti/' . $edition['image']), 'alt' => $edition['alt']);
    }

    private static function correct_count($answers, $edition) {
        $correct = 0;
        foreach ($answers as $i => $choice) {
            $correct += (int) ($choice === $edition['questions'][$i]['correct']);
        }
        return $correct;
    }

    private static function points($correct, $hints) {
        return max(0, 20 * $correct - self::HINT_COST * $hints);
    }

    private static function state($id, $date, $row, $edition) {
        $answers = json_decode($row->answers ?? '[]', true);
        $index = (int) ($row->question_no ?? 0);
        $mask = (int) ($row->hint_mask ?? 0);
        $hints = substr_count(decbin($mask), '1');
        $correct = self::correct_count($answers, $edition);
        $result = array(
            'id' => $id, 'day' => $date, 'total' => self::TOTAL, 'answered' => count($answers), 'correct' => $correct,
            'score' => self::points($correct, $hints), 'hints' => $hints, 'question' => null,
        );
        if ($index === self::TOTAL) {
            $result['ruler'] = $edition['name'];
            if (array_key_exists('fact', $edition)) {
                $result['fact'] = $edition['fact'];
            } else {
                $facts = require __DIR__ . '/ruler-facts.php';
                $result['fact'] = $facts[$edition['image']] ?? null;
            }
            $result['source'] = array(
                'url' => $edition['source_url'] ?? TK_Content::commons_url($edition['source']),
                'credit' => $edition['credit'],
            );
            return $result;
        }

        $current = $edition['questions'][$index];
        $question = array(
            'id' => 'q' . ($index + 1), 'prompt' => $current['prompt'],
            'hasHint' => $current['hint'] !== '', 'choices' => array(),
        );
        if ($mask & (1 << $index)) {
            $question['hint'] = $current['hint'];
        }
        if ($index === 0) {
            $question['image'] = self::portrait($edition);
        }
        foreach ($current['choices'] as $i => $text) {
            $question['choices'][] = array('id' => 'c' . $i, 'text' => $text);
        }
        $result['question'] = $question;
        if (isset($answers[$index])) {
            $result['feedback'] = array(
                'choiceId' => 'c' . $answers[$index], 'correctId' => 'c' . $current['correct'],
                'correct' => $answers[$index] === $current['correct'], 'detail' => $current['detail'],
            );
        }
        return $result;
    }

    private static function comparison($date, $id, $score, $edition, $preview) {
        if (!class_exists('DI_Daily_Scores') || !method_exists('DI_Daily_Scores', 'actors_with_points')) {
            return null;
        }
        $entries = DI_Daily_Scores::actors_with_points(TK_SLUG, $date);
        $missing = array_keys($entries, null, true);
        if ($missing) {
            $missing = array_fill_keys($missing, true);
            global $wpdb;
            $table = self::table('rounds');
            $old = $wpdb->get_results($wpdb->prepare(
                "SELECT identity_key,answers,hint_mask FROM $table WHERE day_key=%s AND question_no >= %d",
                $date, self::TOTAL - 1
            ));
            foreach ((array) $old as $row) {
                $round_id = self::sign('round:' . $date . ':' . $row->identity_key);
                $key = DI_Game_Stats::round_key(TK_SLUG, $round_id, $date);
                $answers = json_decode($row->answers, true);
                if (!isset($missing[$key]) || count($answers) !== self::TOTAL) {
                    continue;
                }
                $hints = substr_count(decbin((int) $row->hint_mask), '1');
                $entries[$key] = self::points(self::correct_count($answers, $edition), $hints);
                dnevne_igrice_record_round(TK_SLUG, $round_id, $date, true, $entries[$key]);
            }
        }
        $own = $preview ? '' : DI_Game_Stats::round_key(TK_SLUG, $id, $date);
        return DI_Daily_Scores::summarize($entries, $own, $score);
    }

    public static function sync_account() { if (class_exists('DI_Players') && is_user_logged_in() && tk_public_playable()) self::play(self::browser(),array('command'=>'state'),false); }

    private static function play($actor, $input, $preview) {
        if (!self::ready() || !$actor) {
            return self::error('unavailable', 'Dnevni izazov trenutno nije dostupan.', 503);
        }

        $command = is_array($input) ? ($input['command'] ?? '') : '';
        if (!in_array($command, array('state', 'start', 'answer', 'advance', 'hint'), true)) {
            return self::error('command', 'Zahtev nije prepoznat.', 400);
        }

        global $wpdb;
        $date = self::today()->format('Y-m-d');
        $id = self::sign('round:' . $date . ':' . $actor);
        $change = in_array($command, array('answer','advance','hint'), true);
        $requested = $choice = null;
        if ($change) {
            if (($input['day'] ?? null) !== $date) {
                return self::error('new_day', 'Stigao je novi dnevni izazov. Osveži stranicu da ga otvoriš.', 409);
            }
            if (($input['roundId'] ?? null) !== $id) {
                return self::error('session', 'Osveži stranicu da nastaviš današnju partiju.', 403);
            }
            $question = $input['questionId'] ?? '';
            if (!is_string($question) || !preg_match('/^q([1-5])$/D', $question, $number)) {
                return self::error('question', 'Pitanje nije prepoznato.', 400);
            }
            $requested = (int) $number[1] - 1;
            if ($command === 'answer') {
                $option = $input['choiceId'] ?? '';
                if (!is_string($option) || !preg_match('/^c([0-3])$/D', $option, $number)) {
                    return self::error('choice', 'Izaberi jedan od ponuđenih odgovora.', 400);
                }
                $choice = (int) $number[1];
            }
        }

        $table = self::table('rounds');
        $lookup = $wpdb->prepare(
            "SELECT question_no,answers,hint_mask,revision FROM $table WHERE day_key=%s AND identity_key=%s",
            $date, $actor
        );
        $row = $wpdb->get_row($lookup);
        if ($wpdb->last_error) {
            return self::error('online', 'Partija trenutno nije dostupna. Pokušaj ponovo.', 503);
        }
        if (!$row && $change && ($requested !== 0 || $command === 'advance')) {
            return self::error('unstarted', 'Najpre odgovori na prvo pitanje.', 409);
        }
        $edition = self::edition($date);
        if (!is_array($edition) || count($edition['questions'] ?? array()) !== self::TOTAL) {
            return self::error('unavailable', 'Dnevni izazov trenutno nije dostupan.', 503);
        }

        // Opening the page reveals the current question without starting an analytics round.
        if (!$row && $command === 'state') {
            return array('round' => self::state($id, $date, null, $edition));
        }

        $starting = !$row;
        if ($starting) {
            $saved = $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $table (day_key,identity_key) VALUES (%s,%s)", $date, $actor));
            $row = $saved !== false ? $wpdb->get_row($lookup) : null;
            if (!$row) {
                return self::error('online', 'Partija trenutno nije dostupna. Pokušaj ponovo.', 503);
            }
        }

        $previous_revision = (int) $row->revision;
        if ($change) {
            $row = self::update_round($table, $lookup, $row, array('day_key'=>$date, 'identity_key'=>$actor), $command, $requested, $choice);
            if (is_wp_error($row)) {
                return $row;
            }
        }

        $state = self::state($id, $date, $row, $edition);
        $finished = $state['answered'] === self::TOTAL;
        if (!$preview && (int) $row->revision > $previous_revision && ($command === 'answer' || $finished)) {
            do_action('dnevne_igre_daily_round_activity', TK_SLUG, $id, $date, $finished, $finished ? $state['score'] : null);
        }
        if (!$preview && ($starting || !$change || $finished) && function_exists('dnevne_igrice_record_round')) {
            dnevne_igrice_record_round(TK_SLUG, $id, $date, $finished, $finished ? $state['score'] : null);
        }
        if ($state['question'] === null) {
            $state['comparison'] = self::comparison($date, $id, $state['score'], $edition, $preview);
        }
        if (!$preview && class_exists('DI_Players')) DI_Players::record('trag-krune',$actor,$date,(int)$state['answered'],self::TOTAL,$finished?(int)$state['score']:null);
        return array('round' => $state);
    }

    private static function update_round($table, $lookup, $row, $who, $command, $requested, $choice) {
        global $wpdb;
        for ($attempt = 0; $attempt < 3; ++$attempt) {
            $index = (int) $row->question_no;
            if ($requested < $index) {
                return $row;
            }
            if ($requested > $index) {
                return self::error('question', 'Ovo pitanje još nije otvoreno.', 409);
            }

            $answers = json_decode($row->answers, true);
            $mask = (int) $row->hint_mask;
            $bit = 1 << $index;
            if ($command === 'advance') {
                if (!isset($answers[$index])) {
                    return self::error('choice', 'Najpre odgovori na trenutno pitanje.', 409);
                }
                $changes = array('question_no'=>$index + 1);
            } else {
                if (isset($answers[$index]) || ($command === 'hint' && ($mask & $bit))) {
                    return $row;
                }
                if ($command === 'hint') {
                    $changes = array('hint_mask'=>$mask | $bit);
                } else {
                    $answers[$index] = $choice;
                    $changes = array('answers'=>wp_json_encode($answers));
                }
            }
            $revision = (int) $row->revision;
            $changes['revision'] = $revision + 1;
            $saved = $wpdb->update($table, $changes, $who + array('revision'=>$revision));
            $row = $saved !== false ? $wpdb->get_row($lookup) : null;
            if (!$row) {
                break;
            }
            if ($saved) {
                return $row;
            }
        }
        return self::error('online', 'Partija trenutno nije dostupna. Pokušaj ponovo.', 503);
    }

}

add_action('rest_api_init', array('TK_Daily', 'routes'));
add_action('wp_ajax_tk_preview_round', array('TK_Daily', 'preview_request'));
add_action('admin_post_tk_reset_preview', array('TK_Daily', 'reset_preview'));
add_action('tk_daily_cleanup', array('TK_Daily', 'cleanup'));
