<?php
/**
 * Plugin Name: Dnevne igre – prenos podataka
 * Description: Privremeni administratorski prenos podataka aplikacije Srbija na dlanu.
 * Version: 1.0.2
 * Requires PHP: 7.4
 */

defined('ABSPATH') || exit;

final class DI_Game_Transfer {
    const OPTIONS = array('snd_settings', 'snd_registration_enabled', 'snd_translations', 'snd_dataset',
        'snd_overrides', 'snd_flag_overrides', 'snd_explore_catalogue', 'snd_ranking_season_4', 'snd_ranking_started',
        'snd_backfill_complete');
    const USER_META = array('snd_progress_v2', 'snd_rank_profile', 'snd_privacy_epoch');
    const COLUMNS = array(
        'ranking' => 'slot_key game_id user_id kind mode season played_on points territory_points quiz_points penalty hidden completed_at policy',
        'games' => 'game_id user_id actor_hash kind mode played_on territory_id territory_name stage outcome guesses max_guesses score question_count skipped assisted language theme started_at last_at completed_at elapsed_seconds revision legacy details',
        'events' => 'created_at played_on event user_id actor_hash game_id view language theme device referrer value code',
    );

    public static function register() {
        foreach (array('inventory'=>'GET','export'=>'GET','import'=>'POST') as $name=>$method) {
            register_rest_route('dnevne-igre-prenos/v1', '/' . $name, array(
                'methods'=>$method, 'callback'=>array(__CLASS__, $name),
                'permission_callback'=>static function () { return current_user_can('manage_options') && class_exists('SND_Site'); },
            ));
        }
    }

    private static function source() {
        return wp_parse_url(home_url('/'), PHP_URL_HOST) === 'cvjetan.dev';
    }

    private static function tables() {
        return array('ranking'=>SND_Ranking::table(), 'games'=>SND_Analytics::games_table(), 'events'=>SND_Analytics::events_table());
    }

    private static function players() {
        global $wpdb;
        $tables = self::tables();
        $slots = $wpdb->esc_like('snd_active_v4_') . '%';
        return $wpdb->get_col($wpdb->prepare(
            "SELECT DISTINCT usr.ID FROM {$wpdb->users} usr
             LEFT JOIN {$wpdb->usermeta} meta ON meta.user_id=usr.ID AND
                (meta.meta_key IN ('snd_progress_v2','snd_rank_profile','snd_privacy_epoch') OR meta.meta_key LIKE %s)
             WHERE meta.umeta_id IS NOT NULL OR EXISTS(SELECT 1 FROM {$tables['games']} WHERE user_id=usr.ID)
                 OR EXISTS(SELECT 1 FROM {$tables['ranking']} WHERE user_id=usr.ID)
             ORDER BY usr.ID ASC", $slots
        ));
    }

    private static function slots() {
        $slots = array();
        foreach (SND_Kinds::ALL as $kind) {
            foreach (array('daily', 'practice') as $mode) {
                $slots[] = SND_Progress::slot($kind, $mode);
            }
        }
        return $slots;
    }

    public static function inventory() {
        global $wpdb;
        $counts = array('users'=>count(self::players()));
        foreach (self::tables() as $name=>$table) {
            $counts[$name] = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");
        }
        $counts['ready'] = SND_Ranking::ready() && SND_Analytics::ready();
        return $counts;
    }

    public static function export($request) {
        if (!self::source()) {
            return new WP_Error('di_transfer_origin', 'Izvoz je dostupan na izvornom sajtu.', array('status'=>403));
        }
        global $wpdb;
        $section = $request->get_param('section');
        $cursor = max(0, (int) $request->get_param('cursor'));
        if ($section === 'options') {
            $options = array();
            foreach (self::OPTIONS as $key) {
                $value = get_option($key, null);
                if ($value !== null) {
                    $options[$key] = $value;
                }
            }
            foreach (SND_Kinds::ALL as $kind) {
                $key = 'snd_day_v' . SND_Game::RULESET . '_' . str_replace('-', '', SND_Game::date()) . '_' . $kind;
                $value = get_option($key);
                if ($value) {
                    $options[$key] = $value;
                }
            }
            return array('rows'=>$options);
        }
        if ($section === 'users') {
            $rows = array();
            $ids = array_slice(array_filter(self::players(), static function ($id) use ($cursor) { return (int) $id > $cursor; }), 0, 20);
            foreach ($ids as $id) {
                $user = get_userdata($id);
                $meta = array();
                $states = array();
                foreach (self::USER_META as $key) {
                    if (metadata_exists('user', $id, $key)) {
                        $meta[$key] = get_user_meta($id, $key, true);
                    }
                }
                foreach (self::slots() as $key) {
                    $token = get_user_meta($id, $key, true);
                    if (!preg_match('/^[a-f0-9]{48}$/D', (string) $token)) {
                        continue;
                    }
                    $state = get_transient('snd_session_' . $token);
                    if (is_array($state) && (int) ($state['owner'] ?? 0) === (int) $id) {
                        $states[$key] = array('token'=>$token, 'state'=>$state);
                    }
                }
                $rows[] = array('id'=>(int) $id, 'login'=>$user->user_login, 'email'=>$user->user_email,
                    'registered'=>$user->user_registered, 'display_name'=>$user->display_name, 'meta'=>$meta, 'states'=>$states,
                    'subscriber'=>in_array('subscriber', $user->roles, true) && !user_can($user, 'edit_posts')
                        && !user_can($user, 'manage_options'));
            }
            return array('rows'=>$rows);
        }
        if ($section === 'verifier') {
            $id = (int) $request->get_param('player_id');
            $user = get_userdata($id);
            if (!$user || !in_array((string) $id, array_map('strval', self::players()), true)
                || !in_array('subscriber', $user->roles, true) || user_can($user, 'edit_posts')
                || user_can($user, 'manage_options')) {
                return new WP_Error('di_transfer_player', 'Nalog nije dostupan za prenos.', array('status'=>404));
            }
            $response = rest_ensure_response(array('id'=>$id, 'hash'=>$user->user_pass));
            $response->header('Cache-Control', 'private, no-store, max-age=0');
            return $response;
        }
        $table = self::tables()[$section] ?? '';
        if (!$table) {
            return new WP_Error('di_transfer_section', 'Nepoznata grupa podataka.', array('status'=>400));
        }
        return array('rows'=>$wpdb->get_results($wpdb->prepare("SELECT * FROM $table WHERE id > %d ORDER BY id ASC LIMIT 100", $cursor), ARRAY_A));
    }

    private static function rewrite_assets($value) {
        if (is_array($value)) {
            return array_map(array(__CLASS__, 'rewrite_assets'), $value);
        }
        if (is_string($value)) {
            return str_replace('https://cvjetan.dev/wp-content/plugins/srbija-na-dlanu/',
                plugins_url('srbija-na-dlanu/'), $value);
        }
        return $value;
    }

    private static function target_user($row, $map) {
        $old = (int) $row['id'];
        // A mapped account may have since changed email or been deleted.
        if (!empty($map[$old])) {
            $id = (int) $map[$old];
            return $id > 0 && get_userdata($id) ? $id : -1;
        }
        return (int) email_exists($row['email']);
    }

    private static function valid_verifier($hash) {
        if (!is_string($hash) || strlen($hash) > 255) {
            return false;
        }
        if (preg_match('~^\$[PH]\$[./0-9A-Za-z]{31}$~D', $hash)) {
            return true;
        }
        $password_hash = strpos($hash, '$wp$') === 0 ? substr($hash, 3) : $hash;
        return password_get_info($password_hash)['algoName'] !== 'unknown';
    }

    private static function create_player($row) {
        $hash = $row['hash'] ?? null;
        if (!self::valid_verifier($hash)) {
            return new WP_Error('di_transfer_verifier', 'Nedostaje važeći zapis za prijavu.');
        }
        $login = $row['login'];
        if (username_exists($login)) {
            $login = substr($login, 0, 43) . '-snd-' . (int) $row['id'];
            if (username_exists($login)) {
                return new WP_Error('di_transfer_login', 'Korisničko ime je zauzeto.');
            }
        }
        $email = $row['email'];
        $preserve_verifier = static function ($data, $update) use ($login, $email, $hash) {
            if (!$update && $data['user_login'] === $login && $data['user_email'] === $email) {
                $data['user_pass'] = $hash;
            }
            return $data;
        };
        add_filter('wp_pre_insert_user_data', $preserve_verifier, PHP_INT_MAX, 2);
        try {
            return wp_insert_user(array('user_login'=>$login, 'user_email'=>$email,
                'user_registered'=>$row['registered'], 'user_pass'=>wp_generate_password(48, true, true),
                'role'=>'subscriber', 'display_name'=>$row['display_name'] ?? $login));
        } finally {
            remove_filter('wp_pre_insert_user_data', $preserve_verifier, PHP_INT_MAX);
        }
    }

    private static function merge_progress($user_id, $incoming) {
        $current = get_user_meta($user_id, 'snd_progress_v2', true);
        $current = is_array($current) ? $current : array();
        $merged = $current;
        foreach (SND_Kinds::ALL as $kind) {
            if (empty($incoming[$kind]) || !is_array($incoming[$kind])) {
                continue;
            }
            $source = $incoming[$kind];
            if (empty($current[$kind]) || !is_array($current[$kind])) {
                $merged[$kind] = $source;
                continue;
            }
            $target = $current[$kind];
            $source_days = (array) ($source['days'] ?? array());
            $target_days = (array) ($target['days'] ?? array());
            $days = $target_days + $source_days;
            ksort($days);
            $target['days'] = $days;
            $target['discovered'] = array_values(array_unique(array_merge(
                (array) ($source['discovered'] ?? array()), (array) ($target['discovered'] ?? array()))));
            $target['completed_games'] = array_slice(array_values(array_unique(array_merge(
                (array) ($source['completed_games'] ?? array()), (array) ($target['completed_games'] ?? array())))), -300);
            $target['practice_count'] = max((int) ($source['practice_count'] ?? 0), (int) ($target['practice_count'] ?? 0));
            foreach (array('quiz_correct'=>'score', 'quiz_total'=>'question_count') as $total=>$field) {
                $target_practice = (int) ($target[$total] ?? 0) - array_sum(array_column($target_days, $field));
                $source_practice = (int) ($source[$total] ?? 0) - array_sum(array_column($source_days, $field));
                $target[$total] = array_sum(array_column($days, $field)) + max(0, $target_practice, $source_practice);
            }
            $merged[$kind] = $target;
        }
        if ($merged !== $current && !update_user_meta($user_id, 'snd_progress_v2', $merged)) {
            return new WP_Error('di_transfer_progress', 'Napredak nije sačuvan.');
        }
        return true;
    }

    private static function transfer_player($row, $user_id) {
        $lock = 'snd_progress_lock_' . $user_id;
        $lease = SND_Lock::acquire($lock);
        if (!$lease) {
            return new WP_Error('di_transfer_busy', 'Igrač trenutno čuva rezultat.');
        }
        try {
            wp_cache_delete($user_id, 'user_meta');
            $meta = (array) ($row['meta'] ?? array());
            $target_epoch = (string) get_user_meta($user_id, 'snd_privacy_epoch', true);
            $source_epoch = (string) ($meta['snd_privacy_epoch'] ?? '');
            if ($target_epoch !== '' && $target_epoch !== $source_epoch) {
                return false;
            }
            foreach (array('snd_rank_profile', 'snd_privacy_epoch') as $key) {
                if (array_key_exists($key, $meta)) {
                    add_user_meta($user_id, $key, $meta[$key], true);
                }
            }
            if (isset($meta['snd_progress_v2']) && is_array($meta['snd_progress_v2'])) {
                $saved = self::merge_progress($user_id, $meta['snd_progress_v2']);
                if (is_wp_error($saved)) {
                    return $saved;
                }
            }
            foreach (self::slots() as $key) {
                if (!isset($row['states'][$key]) || get_user_meta($user_id, $key, true)) {
                    continue;
                }
                $state = $row['states'][$key]['state'];
                $token = $row['states'][$key]['token'];
                if (!is_array($state) || !is_string($token) || !preg_match('/^[a-f0-9]{48}$/D', $token)) {
                    continue;
                }
                $state['owner'] = $user_id;
                $state['privacy_epoch'] = get_user_meta($user_id, 'snd_privacy_epoch', true);
                set_transient('snd_session_' . $token, self::rewrite_assets($state), 30 * DAY_IN_SECONDS);
                add_user_meta($user_id, $key, $token, true);
            }
            return true;
        } finally {
            SND_Lock::release($lock, $lease);
        }
    }

    private static function import_users($rows, $map, $plan) {
        $summary = array('saved'=>count($rows), 'matched'=>0, 'created'=>0, 'skipped'=>0, 'needed'=>array());
        $block_mail = static function () { return true; };
        if (!$plan) {
            add_filter('pre_wp_mail', $block_mail, PHP_INT_MAX);
        }
        try {
            foreach ($rows as $row) {
                $old = (int) $row['id'];
                $user_id = self::target_user($row, $map);
                if ($user_id < 0 || (!$user_id && empty($row['subscriber']))) {
                    ++$summary['skipped'];
                    continue;
                }
                if ($plan) {
                    if ($user_id) {
                        ++$summary['matched'];
                    } else {
                        $summary['needed'][] = $old;
                    }
                    continue;
                }
                if (!$user_id) {
                    $user_id = self::create_player($row);
                    if (is_wp_error($user_id)) {
                        return new WP_Error($user_id->get_error_code(), 'Uvoz naloga nije uspeo.', array('status'=>409));
                    }
                    ++$summary['created'];
                } else {
                    ++$summary['matched'];
                }
                $saved = self::transfer_player($row, (int) $user_id);
                if (is_wp_error($saved)) {
                    return new WP_Error($saved->get_error_code(), 'Uvoz napretka nije uspeo.', array('status'=>409));
                }
                $map[$old] = $saved ? (int) $user_id : -1;
                update_option('di_snd_transfer_user_map', $map, false);
            }
            return $summary;
        } finally {
            if (!$plan) {
                remove_filter('pre_wp_mail', $block_mail, PHP_INT_MAX);
            }
        }
    }

    public static function import($request) {
        if (wp_parse_url(home_url('/'), PHP_URL_HOST) !== 'dnevneigre.rs') {
            return new WP_Error('di_transfer_dest', 'Uvoz je dostupan na odredišnom sajtu.', array('status'=>403));
        }
        global $wpdb;
        $section = $request->get_param('section');
        $rows = $request->get_param('rows');
        $archive = $request->get_param('archive');
        if ($rows === null && is_string($archive) && strlen($archive) <= 7000000) {
            $packed = base64_decode($archive, true);
            $decoded = $packed === false ? false : gzdecode($packed, 10000000);
            $rows = $decoded === false ? null : json_decode($decoded, true);
        }
        if (!is_array($rows) || count($rows) > 100) {
            return new WP_Error('di_transfer_batch', 'Nedostaje grupa podataka.', array('status'=>400));
        }
        $map = (array) get_option('di_snd_transfer_user_map', array());
        if ($section === 'users') {
            return self::import_users($rows, $map, (bool) $request->get_param('plan'));
        }
        $table = self::tables()[$section] ?? '';
        if (!$table || !isset(self::COLUMNS[$section])) {
            return new WP_Error('di_transfer_section', 'Nepoznata grupa podataka.', array('status'=>400));
        }
        $columns = array_flip(explode(' ', self::COLUMNS[$section]));
        $added = 0;
        foreach ($rows as $row) {
            $source_id = (int) $row['id'];
            $row = array_intersect_key($row, $columns);
            $old_user = (int) $row['user_id'];
            $new_user = (int) ($map[$old_user] ?? 0);
            if ($old_user && $new_user <= 0) {
                continue;
            }
            $row['user_id'] = $new_user;
            if (isset($row['actor_hash']) && $new_user) {
                $row['actor_hash'] = SND_Analytics::actor($new_user);
            }
            if ($section === 'ranking') {
                $slot = $row['mode'] === 'daily'
                    ? 'daily:' . $row['season'] . ':' . $new_user . ':' . $row['kind'] . ':' . $row['played_on']
                    : 'game:' . $row['game_id'];
                $row['slot_key'] = hash('sha256', $slot);
                if ($new_user && metadata_exists('user', $new_user, 'snd_rank_profile')) {
                    $profile = (array) get_user_meta($new_user, 'snd_rank_profile', true);
                    $row['hidden'] = !empty($profile['hidden']) ? 1 : 0;
                }
            }
            if ($section === 'events') {
                $event_key = 'di_snd_event_' . $source_id;
                if (get_option($event_key)) {
                    continue;
                }
                $done = $wpdb->insert($table, $row);
                if ($done !== false) {
                    add_option($event_key, 1, '', false);
                }
            } else {
                $found = $section === 'ranking'
                    ? $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE slot_key=%s OR game_id=%s", $row['slot_key'], $row['game_id']))
                    : $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE game_id=%s", $row['game_id']));
                if ($found) {
                    continue;
                }
                $done = $wpdb->insert($table, $row);
            }
            if ($done === false) {
                return new WP_Error('di_transfer_write', 'Greška pri upisu u ' . $section . ' (red ' . $source_id . ').', array('status'=>500));
            }
            $added += (int) $done;
        }
        return array('saved'=>count($rows), 'added'=>$added);
    }
}
add_action('rest_api_init', array('DI_Game_Transfer', 'register'));
