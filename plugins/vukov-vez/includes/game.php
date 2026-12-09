<?php
defined('ABSPATH') || exit;

final class VV_Game {
    const COOKIE = 'vv_player';
    const NS = 'vukov-vez/v1';

    public static function routes() {
        register_rest_route(self::NS, '/daily', array(
            'methods' => 'GET', 'callback' => array(__CLASS__, 'daily'),
            'permission_callback' => '__return_true',
        ));
        register_rest_route(self::NS, '/match', array(
            'methods' => 'POST', 'callback' => array(__CLASS__, 'match'),
            'permission_callback' => array(__CLASS__, 'permission'),
        ));
    }

    private static function sign($message) {
        return hash_hmac('sha256', $message, wp_salt('auth'));
    }

    public static function actor($create = false) {
        $user = get_current_user_id();
        if ($user && !class_exists('DI_Players')) { return self::sign('vv:user:' . $user); }
        $cookie = $_COOKIE[self::COOKIE] ?? '';
        if (!$user && class_exists('DI_Players') && is_string($cookie) && preg_match('/^([a-f0-9]{48})\./',$cookie,$retired) && DI_Players::guest_claimed('vukov-vez',self::sign('vv:guest:'.$retired[1]))) $cookie='';
        if (!is_string($cookie) || !preg_match('/^([a-f0-9]{48})\.([a-f0-9]{64})$/D', $cookie, $parts)
            || !hash_equals(self::sign('vv:cookie:' . $parts[1]), $parts[2])) {
            if (!$create) { return $user && class_exists('DI_Players') ? DI_Players::identity('vukov-vez', '', self::sign('vv:user:' . $user)) : ''; }
            $id = bin2hex(random_bytes(24));
            $cookie = $id . '.' . self::sign('vv:cookie:' . $id);
            setcookie(self::COOKIE, $cookie, array(
                'expires' => time() + 2 * DAY_IN_SECONDS,
                'path' => wp_parse_url(home_url('/'), PHP_URL_PATH) ?: '/',
                'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax',
            ));
            $_COOKIE[self::COOKIE] = $cookie;
            $guest=self::sign('vv:guest:' . $id);
            return $user && class_exists('DI_Players') ? DI_Players::identity('vukov-vez',$guest,self::sign('vv:user:'.$user)) : $guest;
        }
        $guest=self::sign('vv:guest:' . $parts[1]);
        return $user && class_exists('DI_Players') ? DI_Players::identity('vukov-vez',$guest,self::sign('vv:user:'.$user)) : $guest;
    }

    public static function error($code, $status) {
        return new WP_Error('vv_' . $code, $code, array('status' => $status));
    }

    private static function csrf($actor, $date, $edition = '') {
        $suffix = $edition === '' ? '' : ':' . $edition;
        return self::sign('vv:csrf:' . $actor . ':' . $date . $suffix);
    }

    public static function permission($request) {
        $actor = self::actor();
        $date = $request['challenge_id'];
        $edition = $request['edition'] ?? '';
        if (get_current_user_id() && !wp_verify_nonce($request->get_header('X-WP-Nonce'), 'wp_rest')) {
            return self::error('session', 403);
        }
        if (!$actor || !VV_Store::date_valid($date) || !$request->is_json_content_type()
            || !in_array($edition, array('', 'harder', 'replacement'), true)
            || !hash_equals(self::csrf($actor, $date, $edition), $request->get_header('X-VV-Token'))) {
            return self::error('session', 403);
        }
        return true;
    }

    public static function response($data) {
        $response = rest_ensure_response($data);
        $response->header('Cache-Control', 'private, no-store, max-age=0');
        $response->header('Vary', 'Cookie');
        return $response;
    }

    private static function arrangement($date, $actor, $words, $edition = '') {
        $suffix = $edition === '' ? '' : ':' . $edition;
        $columns = array('word' => array(), 'definition' => array());
        foreach ($words as $index => $word) {
            foreach ($columns as $side => &$tokens) {
                $tokens[substr(self::sign("vv:card:$date:$actor:$side:" . $word['id'] . $suffix), 0, 32)] = $index;
            }
            unset($tokens);
        }
        foreach ($columns as &$tokens) {
            ksort($tokens);
        }
        unset($tokens);
        // If one column happens to match the other, rotate it to preserve the puzzle.
        if (array_values($columns['word']) === array_values($columns['definition'])) {
            $first = array_key_first($columns['definition']);
            $index = $columns['definition'][$first];
            unset($columns['definition'][$first]);
            $columns['definition'][$first] = $index;
        }
        return $columns;
    }

    private static function player($date, $actor) {
        global $wpdb;
        $table = VV_Store::table('players');
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE day=%s AND actor=%s", $date, $actor), ARRAY_A);
    }

    private static function history($row) {
        $history = json_decode($row['history'] ?? '[]', true);
        // Existing rounds keep their original array format and token signatures.
        return array('edition' => $history['edition'] ?? '', 'attempts' => $history['attempts'] ?? $history ?? array());
    }

    private static function encode_history($edition, $attempts) {
        return wp_json_encode($edition === '' ? $attempts : array('edition' => $edition, 'attempts' => $attempts));
    }

    private static function score($solved, $mistakes) {
        return max(0, $solved * 10 - $mistakes * 5);
    }

    private static function summary($row, $columns, $words) {
        $solved = array();
        foreach (self::history($row)['attempts'] as list($w, $d)) {
            if ($w === $d) {
                $solved[] = array('word' => array_search($w, $columns['word'], true),
                    'definition' => array_search($d, $columns['definition'], true));
            }
        }
        $mistakes = (int) ($row['mistakes'] ?? 0);
        $data = array(
            'solved' => $solved, 'score' => self::score(count($solved), $mistakes), 'mistakes' => $mistakes,
            'revision' => (int) ($row['revision'] ?? 0), 'completed' => count($solved) === 10,
        );
        if (class_exists('DI_Players') && $row) { DI_Players::record('vukov-vez',$row['actor'], $row['day'],count($solved),10,$data['completed']?(int)$data['score']:null); }
        if ($data['completed']) {
            $data['dictionary'] = array();
            foreach ($columns['word'] as $index) {
                $word = $words[$index];
                $data['dictionary'][] = array('word' => $word['word_sr_latn'], 'cyrl' => $word['word_sr_cyrl'],
                    'definition' => VV_Store::clue($word),
                    'region' => $word['region'], 'note' => $word['usage_note'],
                    'example' => $word['example'], 'source' => $word['source_url']);
            }
        }
        return $data;
    }

    private static function current_edition($date) {
        if (count(VV_Store::replacement_snapshot($date, true)) === 10) {
            return 'replacement';
        }
        return count(VV_Store::harder_snapshot($date, true)) === 10 ? 'harder' : '';
    }

    private static function edition_words($date, $edition) {
        if ($edition === 'replacement') {
            return VV_Store::replacement_snapshot($date);
        }
        return $edition === 'harder' ? VV_Store::harder_snapshot($date) : VV_Store::snapshot($date);
    }

    public static function daily($request) {
        $now = VV_Store::date();
        $date = $now->format('Y-m-d');
        $next = $now->modify('tomorrow')->getTimestamp() * 1000;
        $words = VV_Store::daily($date);
        $actor = self::actor(true);
        $player = self::player($date, $actor);
        $edition = $player ? self::history($player)['edition'] : self::current_edition($date);
        if ($edition !== '') {
            $words = self::edition_words($date, $edition);
        }
        if (count($words) !== 10) {
            return self::response(array('available' => false, 'date' => $date, 'next' => $next));
        }
        $columns = self::arrangement($date, $actor, $words, $edition);
        $output = array('available' => true, 'date' => $date, 'next' => $next, 'edition' => $edition,
            'csrf' => self::csrf($actor, $date, $edition));
        foreach ($columns as $side => $tokens) {
            foreach ($tokens as $id => $index) {
                $word = $words[$index];
                $text = $side === 'word' ? $word['word_sr_latn'] : VV_Store::clue($word);
                $output[$side][] = array('id' => $id, 'text' => $text);
            }
        }
        return self::response($output + self::summary($player, $columns, $words));
    }

    public static function match($request) {
        global $wpdb;
        $date = $request['challenge_id'];
        $edition = $request['edition'] ?? '';
        $now = VV_Store::date();
        $today = $now->format('Y-m-d');
        $yesterday = $now->modify('-1 day')->format('Y-m-d');
        $actor = self::actor();
        $player = self::player($date, $actor);
        // In-flight requests from the previous day may finish existing play during a short grace period.
        if ($date !== $today && !($date === $yesterday && $now->format('H:i') < '00:10' && $player)) {
            return self::error('expired', 409);
        }
        $expected = $player ? self::history($player)['edition'] : self::current_edition($date);
        if ($expected !== $edition) {
            return self::error('edition', 409);
        }
        $words = self::edition_words($date, $edition);
        if (count($words) !== 10) {
            return self::error('expired', 409);
        }
        $columns = self::arrangement($date, $actor, $words, $edition);
        foreach (array('word', 'definition') as $side) {
            $token = $request[$side . '_token'];
            if (!is_string($token) || !isset($columns[$side][$token])) {
                return self::error('invalid', 400);
            }
        }
        if (class_exists('SND_Rate') && !SND_Rate::allow('vv-match', 120, 60, $actor, 480)) {
            return self::error('rate', 429);
        }
        if (!class_exists('SND_Rate')) {
            $rate_key = 'vv_rate_' . self::sign($actor . ':' . intdiv(time(), 60));
            $rate = (int) get_transient($rate_key);
            if ($rate >= 120) {
                return self::error('rate', 429);
            }
            set_transient($rate_key, $rate + 1, 65);
        }
        $w = $columns['word'][$request['word_token']];
        $d = $columns['definition'][$request['definition_token']];
        $table = VV_Store::table('players');
        if (!$player) {
            $written = $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $table (day,actor,user_id,history,started_at) VALUES (%s,%s,%d,%s,%s)",
                $date, $actor, get_current_user_id(), self::encode_history($edition, array()), current_time('mysql', true)));
            if ($written === false) {
                return self::error('retry', 503);
            }
        }
        for ($attempt = 0; $attempt < 5; ++$attempt) {
            $player = self::player($date, $actor);
            if (!$player) {
                break;
            }
            $record = self::history($player);
            if ($record['edition'] !== $edition) {
                return self::error('edition', 409);
            }
            $history = $record['attempts'];
            foreach ($history as $previous) {
                if ($previous === array($w, $d)) {
                    return self::response(array('correct' => $w === $d, 'duplicate' => true) + self::summary($player, $columns, $words));
                }
                if ($previous[0] === $previous[1] && ($previous[0] === $w || $previous[1] === $d)) {
                    return self::response(array('correct' => null) + self::summary($player, $columns, $words));
                }
            }
            $correct = $w === $d;
            $history[] = array($w, $d);
            $mistakes = (int) $player['mistakes'] + ($correct ? 0 : 1);
            $solved = count($history) - $mistakes;
            $update = array(
                'history' => self::encode_history($edition, $history), 'revision' => (int) $player['revision'] + 1,
                'score' => self::score($solved, $mistakes),
                'mistakes' => $mistakes,
            );
            if ($solved === 10) {
                $update['completed_at'] = current_time('mysql', true);
            }
            // Compare-and-swap; concurrent requests reload after a lost update.
            $written = $wpdb->update($table, $update, array('day' => $date, 'actor' => $actor, 'revision' => $player['revision']));
            if ($written === false) {
                break;
            }
            if ($written) {
                do_action('dnevne_igre_daily_round_activity', 'vukov-vez', $actor, $date, $solved === 10, $solved === 10 ? $update['score'] : null);
                return self::response(array('correct' => $correct) + self::summary($update + $player, $columns, $words));
            }
        }
        return self::error('retry', 503);
    }

}
