<?php
// Isolated WordPress analytics integration, with synthetic browser identifiers.
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$root = getenv('WP_ROOT');
if (PHP_SAPI !== 'cli' || !$root || !is_file($root . '/wp-load.php')) { exit(1); }
require $root . '/wp-load.php';
if (!in_array(wp_get_environment_type(), array('local', 'development'), true)) { exit(1); }

function click_check($condition, $label) {
    if (!$condition) { throw new RuntimeException($label); }
}

function click_post($data, $status, $headers = array()) {
    $request = new WP_REST_Request('POST', DI_Catalogue_Clicks::ROUTE);
    $headers += array('Origin' => DI_Google_Identity::origin(), 'Content-Type' => 'application/json');
    foreach ($headers as $name => $value) { $request->set_header($name, $value); }
    $request->set_body(wp_json_encode($data));
    $response = rest_do_request($request);
    click_check($response->get_status() === $status, 'Expected HTTP ' . $status . ', got ' . $response->get_status());
}

function click_delta($report, $before, $clicks, $visitors, $label) {
    click_check((int) ($report['clicks'] ?? 0) - (int) ($before['clicks'] ?? 0) === $clicks &&
        (int) ($report['visitors'] ?? 0) - (int) ($before['visitors'] ?? 0) === $visitors, $label);
}

click_check(DI_Catalogue_Clicks::ready(), 'Analytics schema is initialized');
$catalogue = DI_Catalogue_Clicks::games();
$two = array_slice($catalogue, 0, 2, true);
$game_ids = array_keys($two);
click_check(count($game_ids) === 2, 'Two clickable catalog entries exist');
$a = bin2hex(random_bytes(16));
$b = bin2hex(random_bytes(16));
$table = $wpdb->prefix . 'di_catalogue_clicks';
$actor_key = static function ($actor) { return hash_hmac('sha256', 'di-catalogue-visitor:' . $actor, wp_salt('nonce')); };
$builder = static function ($game, $actor) { return array('game' => (string) $game, 'visitor' => $actor, 'click' => bin2hex(random_bytes(16))); };
$before = DI_Catalogue_Clicks::report($two, 1);
$before_week = DI_Catalogue_Clicks::report($two, 7);
try {
    $first = $builder($game_ids[0], $a);
    click_post($first, 204);
    click_post($first, 204);
    click_post($builder($game_ids[0], $a), 204);
    click_post($builder($game_ids[0], $b), 204);
    click_post($builder($game_ids[1], $a), 204);
    click_post($builder($game_ids[1], $b), 204, array('DNT' => '1'));
    click_post($builder($game_ids[1], $b), 204, array('Sec-GPC' => '1'));
    click_post($builder($game_ids[1], $b), 403, array('Origin' => 'https://outside.example.invalid'));
    click_post($builder($game_ids[1], $b), 403, array('Sec-Fetch-Site' => 'cross-site'));
    click_post($builder('nonexistent-test-game', $b), 404);
    click_post($builder($game_ids[1], 'malformed-visitor'), 400);

    $now = DI_Catalogue_Clicks::report($two, 1);
    click_delta($now, $before, 4, 2, 'Replays and privacy opt-outs are excluded, and the same browser can visit both games');
    click_delta((array) $now['games'][$game_ids[0]], (array) ($before['games'][$game_ids[0]] ?? null), 3, 2, 'Three clicks from two browsers for the first game');
    click_delta((array) $now['games'][$game_ids[1]], (array) ($before['games'][$game_ids[1]] ?? null), 1, 1, 'One click and one browser for the second game');
    $click_key = hash_hmac('sha256', 'di-catalogue-click:' . $first['game'] . ':' . $a . ':' . $first['click'], wp_salt('nonce'));
    $wpdb->update($table, array('clicked_on' => DI_Game_Stats::today()->modify('-3 days')->format('Y-m-d')), array('click_key' => $click_key));
    click_delta(DI_Catalogue_Clicks::report($two, 1), $before, 3, 2, 'Today excludes clicks from earlier dates');
    click_delta(DI_Catalogue_Clicks::report($two, 7), $before_week, 4, 2, 'The period deduplicates visitors across dates');

    wp_set_current_user(0);
    ob_start(); DI_Game_Dashboard::render(); $public = ob_get_clean();
    click_check($public === '', 'The dashboard requires a site administrator');
    $admin = get_users(array('role' => 'administrator', 'number' => 1, 'fields' => 'ID'))[0];
    wp_set_current_user($admin);
    $_GET['tab'] = 'klikovi';
    $_GET['igra'] = $two[$game_ids[0]]['name'];
    ob_start(); DI_Game_Dashboard::render(); $admin_view = ob_get_clean();
    click_check(strpos($admin_view, 'Klikovi iz kataloga') !== false && strpos($admin_view, 'Različiti pregledači') !== false, 'The admin report explains the two metrics');
    click_check(strpos($admin_view, esc_html($two[$game_ids[0]]['name'])) !== false, 'The catalog search presents matching games');
} finally {
    foreach (array($a, $b) as $actor) { $wpdb->delete($table, array('visitor_key' => $actor_key($actor))); }
}
echo "PASS catalogue analytics, repeat clicks, browser deduplication, periods, validation, privacy signals and restricted dashboard.\n";
