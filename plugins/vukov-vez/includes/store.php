<?php
defined('ABSPATH') || exit;

final class VV_Store {
    const HARDER_DATE = '2026-11-27';
    const REPLACEMENT_DATE = '2026-12-08';
    const DEFINITION = 'definition_sr_latn';
    const STATUSES = array('draft_review_required', 'approved', 'hidden');

    public static function clue($word) {
        static $curated;
        if ($curated === null) {
            $curated = require VV_DIR . 'data/reviewed.php';
        }
        $original = $curated[$word['id']] ?? array();
        $definition = $word[self::DEFINITION];
        // A later edit by the site owner takes precedence over the supplied short clue.
        return ($original[self::DEFINITION] ?? null) === $definition ? ($original['short'] ?? $definition) : $definition;
    }

    public static function table($kind) {
        global $wpdb;
        return $wpdb->prefix . 'vv_' . $kind;
    }

    public static function install() {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $collate = $wpdb->get_charset_collate();
        $words = self::table('words');
        $daily = self::table('daily');
        $players = self::table('players');
        dbDelta("CREATE TABLE $words (
            id varchar(64) NOT NULL,
            editorial_status varchar(32) NOT NULL,
            payload longtext NOT NULL,
            created_at datetime NOT NULL,
            updated_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY editorial_status (editorial_status)
        ) $collate;");
        dbDelta("CREATE TABLE $daily (
            day date NOT NULL,
            snapshot longtext NOT NULL,
            created_at datetime NOT NULL,
            PRIMARY KEY  (day)
        ) $collate;");
        dbDelta("CREATE TABLE $players (
            day date NOT NULL,
            actor char(64) NOT NULL,
            user_id bigint(20) unsigned NOT NULL DEFAULT 0,
            revision int unsigned NOT NULL DEFAULT 0,
            history longtext NOT NULL,
            score smallint unsigned NOT NULL DEFAULT 0,
            mistakes smallint unsigned NOT NULL DEFAULT 0,
            completed_at datetime NULL,
            started_at datetime NOT NULL,
            PRIMARY KEY  (day,actor),
            KEY user_day (user_id,day),
            KEY started_at (started_at)
        ) $collate;");
        if (!get_option('vv_seed_loaded')) {
            $seed = require VV_DIR . 'data/words.php';
            $report = self::import($seed);
            if (!$report['rejected']) {
                update_option('vv_seed_loaded', true, false);
            }
        }
        self::publish_reviewed();
    }

    private static function publish_reviewed() {
        if (get_option('vv_reviewed_starter_1')) {
            return;
        }
        global $wpdb;
        $table = self::table('words');
        $originals = array_column(require VV_DIR . 'data/words.php', null, 'id');
        $reviewed = require VV_DIR . 'data/reviewed.php';
        $date = current_time('mysql', true);
        foreach ($reviewed as $id => $changes) {
            $draft = self::clean($originals[$id]);
            $word = self::clean(array_replace($draft, $changes, array('editorial_status' => 'approved')));
            if (is_wp_error($word)) {
                return;
            }
            $updated = $wpdb->update($table, array(
                'editorial_status' => 'approved', 'payload' => wp_json_encode($word), 'updated_at' => $date,
            ), array(
                'id' => $id, 'editorial_status' => self::STATUSES[0], 'payload' => wp_json_encode($draft),
            ));
            if ($updated === false) {
                return;
            }
        }
        update_option('vv_reviewed_starter_1', true, false);
    }

    public static function date($now = 'now') {
        return new DateTimeImmutable($now, new DateTimeZone('Europe/Belgrade'));
    }

    public static function date_valid($date) {
        return is_string($date) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)
            && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }

    public static function clean($input) {
        $word = array();
        foreach (array('id', 'word_sr_latn', 'word_sr_cyrl', 'category', 'region', 'collision_group', 'usage_note', 'example') as $field) {
            $word[$field] = isset($input[$field]) && is_string($input[$field]) ? sanitize_text_field($input[$field]) : '';
        }
        $word[self::DEFINITION] = isset($input[self::DEFINITION]) && is_string($input[self::DEFINITION])
            ? sanitize_textarea_field($input[self::DEFINITION]) : '';
        $word['source_url'] = isset($input['source_url']) && is_string($input['source_url']) ? esc_url_raw($input['source_url'], array('https', 'http')) : '';
        $word['difficulty'] = isset($input['difficulty']) && is_scalar($input['difficulty']) ? (int) $input['difficulty'] : 0;
        $word['editorial_status'] = in_array($input['editorial_status'] ?? '', self::STATUSES, true) ? $input['editorial_status'] : self::STATUSES[0];
        if (!preg_match('/^[a-z0-9_-]{1,64}$/D', $word['id']) || !$word['word_sr_latn']
            || !$word[self::DEFINITION] || !in_array($word['difficulty'], array(1, 2, 3), true)) {
            return new WP_Error('vv_word', 'Potrebni su stabilan ID, reč, značenje na srpskom i težina 1–3.');
        }
        foreach ($word as $value) {
            if (is_string($value) && strlen($value) > 1600) {
                return new WP_Error('vv_word', 'Jedno od polja je predugačko.');
            }
        }
        return $word;
    }

    public static function words($status = null) {
        global $wpdb;
        $table = self::table('words');
        $sql = "SELECT payload FROM $table";
        if ($status) {
            $sql .= $wpdb->prepare(' WHERE editorial_status=%s', $status);
        }
        return array_map(static function ($row) {
            return json_decode($row, true);
        }, $wpdb->get_col($sql . ' ORDER BY id'));
    }

    public static function save_word($word, $import = false) {
        global $wpdb;
        $table = self::table('words');
        $current = $wpdb->get_var($wpdb->prepare("SELECT payload FROM $table WHERE id=%s", $word['id']));
        if ($current && $import && (json_decode($current, true)['editorial_status'] ?? '') !== self::STATUSES[0]) {
            return 'unchanged';
        }
        if ($current === wp_json_encode($word)) {
            return 'unchanged';
        }
        $row = array('editorial_status' => $word['editorial_status'], 'payload' => wp_json_encode($word), 'updated_at' => current_time('mysql', true));
        if ($current) {
            // An import cannot overwrite a draft that was approved concurrently.
            $conditions = array('id' => $word['id']);
            if ($import) {
                $conditions['editorial_status'] = self::STATUSES[0];
            }
            $result = $wpdb->update($table, $row, $conditions);
            return $result === false ? 'rejected' : ($result ? 'updated' : 'unchanged');
        }
        $row += array('id' => $word['id'], 'created_at' => $row['updated_at']);
        return $wpdb->insert($table, $row) === false ? 'rejected' : 'inserted';
    }

    public static function import($entries) {
        $report = array_fill_keys(array('inserted', 'updated', 'unchanged', 'rejected'), 0);
        if (!is_array($entries) || count($entries) > 1500) {
            ++$report['rejected'];
            return $report;
        }
        foreach ($entries as $input) {
            if (!is_array($input)) {
                ++$report['rejected'];
                continue;
            }
            $input['editorial_status'] = self::STATUSES[0];
            $word = self::clean($input);
            $result = is_wp_error($word) ? 'rejected' : self::save_word($word, true);
            ++$report[$result];
        }
        return $report;
    }

    private static function normal($value) {
        $value = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $value);
        return trim(function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value));
    }

    public static function collision($one, $two) {
        if ($one['id'] === $two['id'] || self::normal($one['word_sr_latn']) === self::normal($two['word_sr_latn'])) {
            return true;
        }
        if (!empty($one['collision_group']) && self::normal($one['collision_group']) === self::normal($two['collision_group'] ?? '')) {
            return true;
        }
        $a = self::normal($one[self::DEFINITION]);
        $b = self::normal($two[self::DEFINITION]);
        return $a === $b || (strlen($a) > 16 && strlen($b) > 16 && levenshtein($a, $b) <= 2);
    }

    public static function compatible($candidate, $chosen) {
        foreach ($chosen as $word) {
            if (self::collision($candidate, $word)) {
                return false;
            }
        }
        return true;
    }

    public static function pick($pool, $date, $recent) {
        if (count($pool) < 10) {
            return array();
        }
        // Try different deterministic orders in case an early choice blocks several entries.
        for ($pass = 0; $pass < 12; ++$pass) {
            $chosen = array();
            $categories = array();
            $levels = array(1 => 0, 2 => 0, 3 => 0);
            $targets = array(1 => 2, 2 => 6, 3 => 2);
            $hashes = array();
            foreach ($pool as $word) {
                $hashes[$word['id']] = hash('sha256', "$date:$pass:" . $word['id']);
            }
            while (count($chosen) < 10) {
                $best = null;
                $priority = null;
                foreach ($pool as $candidate) {
                    if (!self::compatible($candidate, $chosen)) {
                        continue;
                    }
                    $order = array($recent[$candidate['id']] ?? 0, $categories[$candidate['category']] ?? 0,
                        max(0, $levels[$candidate['difficulty']] - $targets[$candidate['difficulty']] + 1), $hashes[$candidate['id']]);
                    if ($priority === null || $order < $priority) {
                        $priority = $order;
                        $best = $candidate;
                    }
                }
                if (!$best) {
                    break;
                }
                $chosen[] = $best;
                ++$levels[$best['difficulty']];
                $categories[$best['category']] = ($categories[$best['category']] ?? 0) + 1;
            }
            if (count($chosen) === 10) {
                return $chosen;
            }
        }
        return array();
    }

    public static function snapshot($date) {
        global $wpdb;
        $table = self::table('daily');
        $raw = $wpdb->get_var($wpdb->prepare("SELECT snapshot FROM $table WHERE day=%s", $date));
        return $raw ? json_decode($raw, true) : array();
    }

    public static function harder_snapshot($date, $publish = false) {
        if ($date !== self::HARDER_DATE) {
            return array();
        }
        $option = 'vv_daily_harder_' . $date;
        $saved = get_option($option, array());
        if ($saved || !$publish) {
            return $saved;
        }

        // Four level-3 clues and six level-2 clues, from the reviewed word bank.
        $ids = array('vr_0056', 'vr_0080', 'vr_0249', 'vr_0250', 'vr_0012',
            'vr_0061', 'vr_0103', 'vr_0116', 'vr_0203', 'vr_0227');
        $approved = array_column(self::words('approved'), null, 'id');
        $words = array();
        foreach ($ids as $id) {
            if (!isset($approved[$id]) || !self::compatible($approved[$id], $words)) {
                return array();
            }
            $words[] = $approved[$id];
        }
        add_option($option, $words, '', false);
        return get_option($option, array());
    }

    public static function replacement_snapshot($date, $publish = false) {
        if ($date !== self::REPLACEMENT_DATE) {
            return array();
        }
        $option = 'vv_daily_replacement_' . $date;
        $saved = get_option($option, array());
        if ($saved || !$publish) {
            return $saved;
        }
        $words = self::snapshot($date);
        $index = array_search('vr_0106', array_column($words, 'id'), true);
        if (count($words) !== 10 || $index === false) {
            return array();
        }
        $others = array_diff_key($words, array($index => true));
        $clues = array_map(array(__CLASS__, 'normal'), array_map(array(__CLASS__, 'clue'), $others));
        $approved = array_column(self::words('approved'), null, 'id');
        foreach (array('vr_0090', 'vr_0095', 'vr_0093') as $id) {
            $word = $approved[$id] ?? null;
            if ($word && self::compatible($word, $others) && !in_array(self::normal(self::clue($word)), $clues, true)) {
                // Started rounds keep the original snapshot and its token signatures.
                $words[$index] = $word;
                add_option($option, $words, '', false);
                return get_option($option, array());
            }
        }
        return array();
    }

    public static function recent($date) {
        global $wpdb;
        $table = self::table('daily');
        $from = self::date($date)->modify('-14 days')->format('Y-m-d');
        $seen = array();
        foreach ($wpdb->get_results($wpdb->prepare("SELECT day,snapshot FROM $table WHERE day >= %s AND day < %s ORDER BY day", $from, $date), ARRAY_A) as $index => $row) {
            $words = array_merge(json_decode($row['snapshot'], true) ?: array(), self::replacement_snapshot($row['day']));
            foreach ($words as $word) {
                $seen[$word['id']] = $index + 1;
            }
        }
        return $seen;
    }

    public static function store_day($date, $words, $schedule = false) {
        global $wpdb;
        $table = self::table('daily');
        if (count($words) !== 10) {
            return false;
        }
        $json = wp_json_encode($words);
        $now = current_time('mysql', true);
        if ($schedule) {
            if ($date <= self::date()->format('Y-m-d')) {
                return false;
            }
            $saved = $wpdb->query($wpdb->prepare("INSERT INTO $table (day,snapshot,created_at) VALUES (%s,%s,%s)
                ON DUPLICATE KEY UPDATE snapshot=VALUES(snapshot)", $date, $json, $now));
        } else {
            $saved = $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $table (day,snapshot,created_at) VALUES (%s,%s,%s)", $date, $json, $now));
        }
        return $saved !== false;
    }

    public static function daily($date) {
        $saved = self::snapshot($date);
        if ($saved) {
            return $saved;
        }
        if ($date !== self::date()->format('Y-m-d')) {
            return array();
        }
        self::publish_reviewed();
        $pool = self::words('approved');
        $select = self::pick($pool, $date, self::recent($date));
        if (!$select || !self::store_day($date, $select)) {
            return array();
        }
        return self::snapshot($date);
    }

    public static function cleanup() {
        global $wpdb;
        $table = self::table('players');
        $wpdb->query($wpdb->prepare("DELETE FROM $table WHERE user_id=0 AND started_at < %s", gmdate('Y-m-d H:i:s', time() - 14 * DAY_IN_SECONDS)));
    }
}
