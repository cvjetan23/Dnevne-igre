<?php
// Run against an isolated WordPress installation. Never change live challenges here.
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$root = getenv('WP_ROOT');
if (PHP_SAPI !== 'cli' || !$root || !is_file($root . '/wp-load.php')) { exit(1); }
require $root . '/wp-load.php';
if (!in_array(wp_get_environment_type(), array('local', 'development'), true)) { exit(1); }

function replacement_check($condition, $label) {
    if (!$condition) { throw new RuntimeException($label); }
}

function replacement_call($path, $body = null, $csrf = '') {
    $r = new WP_REST_Request($body === null ? 'GET' : 'POST', $path);
    if ($body !== null) {
        $r->set_header('Content-Type', 'application/json');
        $r->set_header('X-VV-Token', $csrf);
        $r->set_body(wp_json_encode($body));
    }
    return rest_do_request($r);
}

$date = VV_Store::REPLACEMENT_DATE;
$old_key = 'snd_day_v' . SND_Game::RULESET . '_' . str_replace('-', '', $date) . '_district';
$new_key = $old_key . '_rs-19';
$old_option = get_option($old_key, null);
$new_option = get_option($new_key, null);
$settings = get_option('snd_settings', null);
$word_option = 'vv_daily_replacement_' . $date;
$word_edition = get_option($word_option, null);
$daily_table = VV_Store::table('daily');
$players_table = VV_Store::table('players');
$old_words = $wpdb->get_row($wpdb->prepare("SELECT * FROM $daily_table WHERE day=%s", $date), ARRAY_A);
$actors = array();
$token = '';
try {
    wp_set_current_user(0);
    $districts = SND_Data::pool('district');
    $original = SND_Game::challenge('district', 'practice', $date);
    $original['mode'] = 'daily';
    $original['target'] = $districts['rs-27'];
    $original['questions'] = SND_Game::questions($original['target'], $districts, $districts, 'legacy');
    $original['questions'][2] = SND_Flags::question($districts['rs-02'], 'legacy');
    $original['storage_key'] = $old_key;
    update_option($old_key, $original, false);
    update_option('snd_settings', array_merge(SND_Settings::all(), array('rounds' => array('population', 'administration', 'flag', 'landmark'))), false);
    SND_Settings::reset();
    delete_option($new_key);

    $changed = SND_Game::challenge('district', 'daily', $date);
    replacement_check($changed['target']['id'] === 'rs-19' && $changed['storage_key'] === $new_key, 'Fresh sessions see the complete replacement district');
    replacement_check(get_option($old_key) === $original, 'The old district and all its question identifiers remain frozen');
    replacement_check(SND_Game::challenge('district', 'daily', $date) === $changed, 'The new edition is stable');
    $different_selection = $original;
    $different_selection['target'] = $districts['rs-02'];
    update_option($old_key, $different_selection, false);
    replacement_check(SND_Game::challenge('district', 'daily', $date) === $different_selection, 'An existing alternative district retains priority');
    update_option($old_key, $original, false);
    replacement_check(array_column($changed['questions'], 'type') === array('population', 'seat', 'flag', 'landmark'), 'All four contextual questions exist');
    replacement_check($changed['questions'][2]['i18n_data']['place'] === 'Kruševac', 'The flag belongs to the district seat');
    replacement_check(!empty($changed['questions'][3]['image']) && !empty($changed['questions'][3]['source']), 'The landmark has an attributed photo');
    replacement_check(SND_Flags::question($original['target'], 'missing', true) === null, 'District flags never introduce another place');
    $local_quiz = SND_Game::questions($original['target'], $districts, $districts, 'context');
    replacement_check($local_quiz[2]['type'] === 'distance' && strpos($local_quiz[2]['title'], $original['target']['name']) !== false, 'Missing flag uses a question about the current district');

    if (SND_Game::date() === $date) {
        $token = bin2hex(random_bytes(24));
        set_transient('snd_session_' . $token, array('challenge_key' => $old_key, 'owner' => 0, 'stage' => 'quiz', 'answers' => array()), 60);
        $loaded = SND_Game::load($token);
        replacement_check(!is_wp_error($loaded) && $loaded['challenge']['target']['id'] === 'rs-27', 'An existing district session resumes its own edition');
        replacement_check(SND_Game::question_for($loaded, 2) === $original['questions'][2], 'Existing questions and choice identifiers remain playable');
    }

    $approved = array_column(VV_Store::words('approved'), null, 'id');
    $pool = array_diff_key($approved, array_flip(array('vr_0090', 'vr_0095', 'vr_0093', 'vr_0106')));
    $pool = array_filter($pool, static function ($word) use ($approved) {
        return !VV_Store::collision($word, $approved['vr_0106']);
    });
    $words = array_slice(VV_Store::pick($pool, $date, array()), 0, 9);
    array_splice($words, 3, 0, array($approved['vr_0106']));
    $wpdb->replace($daily_table, array('day' => $date, 'snapshot' => wp_json_encode($words), 'created_at' => current_time('mysql', true)));
    delete_option($word_option);
    $new_words = VV_Store::replacement_snapshot($date, true);
    replacement_check(count($new_words) === 10 && $new_words[3]['id'] === 'vr_0090', 'An approved word replaces komšika');
    replacement_check(array_diff_key($new_words, array(3 => true)) === array_diff_key($words, array(3 => true)), 'The remaining nine words and their indices are preserved');
    replacement_check(VV_Store::snapshot($date) === $words, 'The original word list is preserved');
    replacement_check(VV_Store::replacement_snapshot($date, true) === $new_words, 'The published alternative is immutable');
    replacement_check(in_array('vr_0090', array_keys(VV_Store::recent('2026-12-09')), true), 'The revised word counts in the recent rotation');

    if (VV_Store::date()->format('Y-m-d') === $date) {
        unset($_COOKIE[VV_Game::COOKIE]);
        $actor = VV_Game::actor(true);
        $actors[] = $actor;
        $created = $wpdb->insert($players_table, array(
            'day' => $date, 'actor' => $actor, 'history' => '[[0,0]]',
            'score' => 10, 'revision' => 1, 'started_at' => current_time('mysql', true)
        ));
        replacement_check($created === 1, 'The old player fixture is available');
        $response = replacement_call('/vukov-vez/v1/daily');
        replacement_check($response->get_status() === 200, 'Vukov vez is published in the isolated fixture');
        $started = $response->get_data();
        replacement_check($started['edition'] === '' && in_array('komšika', array_column($started['word'], 'text'), true), 'The started board keeps its original word');
        replacement_check($started['score'] === 10 && count($started['solved']) === 1, 'The previous match and score are retained');

        unset($_COOKIE[VV_Game::COOKIE]);
        $fresh = replacement_call('/vukov-vez/v1/daily')->get_data();
        $actors[] = VV_Game::actor();
        replacement_check($fresh['edition'] === 'replacement' && $fresh['score'] === 0, 'A new player gets the new edition');
        $words_by_label = array_column($fresh['word'], 'id', 'text');
        $definitions_by_label = array_column($fresh['definition'], 'id', 'text');
        replacement_check(!isset($words_by_label['komšika']) && isset($words_by_label['adžamija']), 'The new word appears in the public board');
        $move = array('challenge_id' => $date, 'edition' => $fresh['edition'],
            'word_token' => $words_by_label['adžamija'], 'definition_token' => $definitions_by_label[VV_Store::clue($new_words[3])]);
        $matched = replacement_call('/vukov-vez/v1/match', $move, $fresh['csrf'])->get_data();
        replacement_check($matched['correct'] === true && $matched['score'] === 10, 'The replacement word can be solved through the normal REST route');
        $replay = replacement_call('/vukov-vez/v1/match', $move, $fresh['csrf'])->get_data();
        replacement_check($replay['duplicate'] === true && $replay['score'] === 10, 'Replaying the new match does not duplicate points');
    }
} finally {
    foreach (array($old_key => $old_option, $new_key => $new_option, 'snd_settings' => $settings,
        $word_option => $word_edition) as $option => $previous) {
        if ($previous === null) { delete_option($option); }
        else { update_option($option, $previous, false); }
    }
    if ($old_words) { $wpdb->replace($daily_table, $old_words); }
    else { $wpdb->delete($daily_table, array('day' => $date)); }
    if ($token) { delete_transient('snd_session_' . $token); }
    foreach ($actors as $actor) { $wpdb->delete($players_table, array('day' => $date, 'actor' => $actor)); }
}
echo "PASS daily district and word replacement, verified content and preserved sessions.\n";
