<?php
// Run only against the shared, isolated WordPress test fixture.
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$root = getenv('WP_ROOT');
if (PHP_SAPI !== 'cli' || !$root || !is_file($root . '/wp-load.php')) { exit(1); }
require $root . '/wp-load.php';
if (!in_array(wp_get_environment_type(), array('local', 'development'), true)) { exit(1); }

function analytics_check($condition, $message) {
    if (!$condition) { throw new RuntimeException($message); }
}

function analytics_request($path, $body = null, $headers = array(), $status = 200) {
    $request = new WP_REST_Request($body === null ? 'GET' : 'POST', $path);
    if ($body !== null) {
        $request->set_header('Content-Type', 'application/json');
        $request->set_body(wp_json_encode($body));
    }
    foreach ($headers as $name=>$value) { $request->set_header($name, $value); }
    $response = rest_do_request($request);
    analytics_check($response->get_status() === $status, $path . ' returned ' . $response->get_status() . ' instead of ' . $status);
    return $response->get_data();
}

function analytics_delta($slug, $before, $expected) {
    $current = DI_Game_Analytics::report(1, $slug)[$slug] ?? array();
    foreach ($expected as $key=>$value) {
        analytics_check(($current[$key] ?? 0) - ($before[$key] ?? 0) === $value, $slug . ' unexpected ' . $key . ' count');
    }
}

analytics_check(DI_Game_Analytics::ready(), 'The unified analytics schema is installed');
$today = DI_Game_Stats::today()->format('Y-m-d');
$before = DI_Game_Analytics::report(1);
$open_route = '/dnevne-igre/v1/game-opening';
$visitor = bin2hex(random_bytes(16));
$other = bin2hex(random_bytes(16));
$open = array('game'=>'vukov-vez', 'visitor'=>$visitor, 'opening'=>bin2hex(random_bytes(16)));
$origin = array('Origin'=>DI_Google_Identity::origin(), 'Sec-Fetch-Site'=>'same-origin');
$rounds = array();
$old_settings = get_option('snd_settings', null);
$old_status = get_option(DI_Game_Hub::STATUS_OPTION . '_pod-kljucem', null);

try {
    analytics_request($open_route, $open, $origin, 204);
    analytics_request($open_route, $open, $origin, 204);
    $open['opening'] = bin2hex(random_bytes(16));
    analytics_request($open_route, $open, $origin, 204);
    $open['visitor'] = $other;
    analytics_request($open_route, $open, $origin + array('DNT'=>'1'), 204);
    analytics_request($open_route, $open, $origin + array('Sec-GPC'=>'1'), 204);
    analytics_request($open_route, $open, array('Origin'=>'https://outside.example.invalid'), 403);
    analytics_request($open_route, $open, $origin, 204);
    $open['game'] = 'pod-kljucem';
    update_option(DI_Game_Hub::STATUS_OPTION . '_pod-kljucem', 'test', false);
    analytics_request($open_route, $open, $origin, 204);
    do_action('dnevne_igre_daily_round_activity', 'pod-kljucem', bin2hex(random_bytes(16)), $today, true, 80);
    analytics_delta('vukov-vez', $before['vukov-vez'] ?? array(), array('openings'=>3, 'browsers'=>2, 'started'=>0));
    analytics_delta('pod-kljucem', $before['pod-kljucem'] ?? array(), array('openings'=>0, 'started'=>0));

    // Vukov vez emits analytics on saved matches, including the confirmed final score.
    unset($_COOKIE[VV_Game::COOKIE]);
    $word_round = analytics_request('/vukov-vez/v1/daily');
    $word_actor = VV_Game::actor();
    $rounds['vukov-vez'][] = $word_actor;
    analytics_delta('vukov-vez', $before['vukov-vez'] ?? array(), array('started'=>0));
    $words = VV_Store::snapshot($today);
    if ($word_round['edition'] === 'harder') { $words = VV_Store::harder_snapshot($today); }
    if ($word_round['edition'] === 'replacement') { $words = VV_Store::replacement_snapshot($today); }
    $terms = array_column($word_round['word'], 'id', 'text');
    $definitions = array_column($word_round['definition'], 'id', 'text');
    foreach ($words as $word) {
        $move = array('challenge_id'=>$today, 'edition'=>$word_round['edition'],
            'word_token'=>$terms[$word['word_sr_latn']], 'definition_token'=>$definitions[VV_Store::clue($word)]);
        $reply = analytics_request('/vukov-vez/v1/match', $move, array('X-VV-Token'=>$word_round['csrf']));
        analytics_check($reply['correct'] === true, 'The test matched an exact pair');
    }
    analytics_request('/vukov-vez/v1/match', $move, array('X-VV-Token'=>$word_round['csrf']));
    analytics_delta('vukov-vez', $before['vukov-vez'] ?? array(), array('started'=>1, 'finished'=>1, 'points'=>100, 'scored'=>1));

    // Oko kustosa counts completion at the last saved answer, without requesting a result screen.
    unset($_COOKIE['oko_player']);
    $art_actor = OKO_Rounds::identity(true);
    $rounds['oko-kustosa'][] = $art_actor;
    $art = OKO_Game::round(OKO_Game::today());
    $art_headers = array('X-OKO-Token'=>OKO_Rounds::token($art_actor, $today));
    foreach ($art['expected'] as $step=>$answer) {
        $guess = $step === 2 ? $answer : array_column($art['questions'][$step]['options'], 'value', 'label')[$answer];
        analytics_request('/oko-kustosa/v1/odgovor', array('day'=>$today, 'step'=>$step, 'guess'=>$guess), $art_headers);
    }
    analytics_delta('oko-kustosa', $before['oko-kustosa'] ?? array(), array('started'=>1, 'finished'=>1, 'points'=>100, 'scored'=>1));

    // Trag krune state and the start button do not count as the first answer.
    TK_Daily::browser(true);
    $crown_headers = array('X-Trag-Krune'=>TK_Daily::token());
    $crown = analytics_request('/trag-krune/v1/round', array('command'=>'start'), $crown_headers)['round'];
    $rounds['trag-krune'][] = $crown['id'];
    analytics_delta('trag-krune', $before['trag-krune'] ?? array(), array('started'=>0));
    while ($crown['question']) {
        $question = $crown['question'];
        $context = array('day'=>$today, 'roundId'=>$crown['id'], 'questionId'=>$question['id']);
        analytics_request('/trag-krune/v1/round', $context + array('command'=>'answer', 'choiceId'=>$question['choices'][0]['id']), $crown_headers);
        $crown = analytics_request('/trag-krune/v1/round', $context + array('command'=>'advance'), $crown_headers)['round'];
    }
    analytics_delta('trag-krune', $before['trag-krune'] ?? array(), array('started'=>1, 'finished'=>1, 'points'=>$crown['score'], 'scored'=>1));

    update_option('snd_settings', array_merge(SND_Settings::all(), array('analytics_enabled'=>true, 'guest_analytics'=>true)), false);
    SND_Settings::reset();
    foreach (DI_Game_Hub::geographic_games() as $kind=>list($slug)) {
        $round = analytics_request('/srbija-na-dlanu/v1/start', array('kind'=>$kind, 'mode'=>'daily'));
        $token = $round['token'];
        $state = SND_Game::load($token);
        $rounds[$slug][] = $state['game_id'];
        analytics_delta($slug, $before[$slug] ?? array(), array('started'=>0));
        $round = analytics_request('/srbija-na-dlanu/v1/action', array(
            'token'=>$token, 'revision'=>$state['revision'], 'action'=>'guess', 'value'=>$state['challenge']['target']['id'],
        ));
        $round = analytics_request('/srbija-na-dlanu/v1/action', array(
            'token'=>$token, 'revision'=>$round['state']['revision'], 'action'=>'finish',
        ));
        analytics_check($round['state']['stage'] === 'complete', 'Geographic test result completed');
        $day_report = DI_Game_Analytics::report(7, $slug, true);
        analytics_delta($slug, $before[$slug] ?? array(), array('started'=>1, 'finished'=>1, 'scored'=>1));
        analytics_check($day_report[$today]['started'] === ($before[$slug]['started'] ?? 0) + 1, 'Round belongs to its challenge day');
        delete_transient('snd_session_' . $token);
    }

    $synthetic = bin2hex(random_bytes(16));
    $rounds['vukov-vez'][] = $synthetic;
    $_SERVER['HTTP_SEC_GPC'] = '1';
    do_action('dnevne_igre_daily_round_activity', 'vukov-vez', $synthetic, $today, true, 99);
    unset($_SERVER['HTTP_SEC_GPC']);
    analytics_delta('vukov-vez', $before['vukov-vez'] ?? array(), array('started'=>1, 'finished'=>1));
    do_action('dnevne_igre_daily_round_activity', 'vukov-vez', $synthetic, $today, false, null);
    do_action('dnevne_igre_daily_round_activity', 'vukov-vez', $synthetic, $today, true, 0);
    do_action('dnevne_igre_daily_round_activity', 'vukov-vez', $synthetic, $today, true, 99);
    analytics_delta('vukov-vez', $before['vukov-vez'] ?? array(), array('started'=>2, 'finished'=>2, 'points'=>100, 'scored'=>2));
} finally {
    if ($old_status === null) { delete_option(DI_Game_Hub::STATUS_OPTION . '_pod-kljucem'); }
    else { update_option(DI_Game_Hub::STATUS_OPTION . '_pod-kljucem', $old_status, false); }
    if ($old_settings === null) { delete_option('snd_settings'); }
    else { update_option('snd_settings', $old_settings, false); }
    SND_Settings::reset();
    foreach (array($visitor, $other) as $browser) {
        $wpdb->delete($wpdb->prefix . 'di_game_openings', array('visitor_key'=>hash_hmac('sha256','di-game-browser:' . $browser, wp_salt('nonce'))));
    }
    foreach ($rounds as $slug=>$ids) {
        foreach ($ids as $id) {
            $hash = hash_hmac('sha256', 'di-game-play:' . $slug . ':' . $today . ':' . $id, wp_salt('auth'));
            $wpdb->delete($wpdb->prefix . 'di_game_play', array('game_key'=>$slug, 'round_key'=>$hash));
        }
    }
}
echo "PASS unified analytics for eight native games, opening deduplication, privacy signals and confirmed scores.\n";
