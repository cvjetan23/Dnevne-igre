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
$previous_order = get_option(DNEVNE_IGRICE_CATALOGUE_ORDER_OPTION, null);
$previous_popularity = get_transient(DI_Catalogue_Clicks::POPULARITY_CACHE);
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

    $local = '/vukov-vez/?lang=sr#igra';
    $external = 'https://outside.example.invalid/igra?lang=sr&level=2&level=3&seed=a%2Bb&utm_source=staro&utm_medium=mail&utm_campaign=dnevna#pocetak';
    $tagged = 'https://outside.example.invalid/igra?lang=sr&level=2&level=3&seed=a%2Bb&utm_campaign=dnevna&utm_source=dnevneigre.rs&utm_medium=referral#pocetak';
    click_check(dnevne_igrice_game_link($local) === home_url($local), 'First-party game links keep their original query and fragment');
    click_check(dnevne_igrice_game_link($external) === $tagged && dnevne_igrice_game_link($tagged) === $tagged, 'Outbound links carry source and medium once, with the original parameters and fragment');
    click_check(dnevne_igrice_game_link($external, false) === $external, 'Editable links use the original destination');

    for ($i = 0; $i < 3; $i++) { click_post($builder($game_ids[1], $a), 204); }
    delete_transient(DI_Catalogue_Clicks::POPULARITY_CACHE);
    $manual = array_map('strval', array_reverse($game_ids));
    update_option(DNEVNE_IGRICE_CATALOGUE_ORDER_OPTION, $manual, false);
    $ordered = dnevne_igrice_sort_catalogue(array_values($two));
    click_check(array_map('strval', array_column($ordered, 'id')) === $manual, 'The manually ordered games keep their saved position');
    $popular = DI_Catalogue_Clicks::ranks($ordered);
    click_check($popular[$game_ids[0]] === 0 && $popular[$game_ids[1]] === 1, 'Popularity uses different browsers independently of the manual order and repeat clicks');
    $popularity = get_transient(DI_Catalogue_Clicks::POPULARITY_CACHE);
    click_check(is_array($popularity) && $popularity['day'] === DI_Game_Stats::today()->format('Y-m-d'), 'Popularity is cached for the current day');

    $names = array(array('id'=>'wp-9001', 'name'=>'Žirafa'), array('id'=>'native-vukov-vez', 'name'=>'Vukov vez'), array('id'=>'wp-9002', 'name'=>'Anagram'));
    update_option(DNEVNE_IGRICE_CATALOGUE_ORDER_OPTION, 'popular', false);
    click_check(dnevne_igrice_sort_catalogue($names)[0]['id'] === 'native-vukov-vez', 'Previous order settings use the editorial arrangement until a manual order is saved');
    $saved_with_hidden = array('wp-9001', 'hidden-game', 'wp-9002');
    $visible = array('wp-9001', 'wp-9002', 'native-vukov-vez');
    $new_order = dnevne_igrice_merge_catalogue_order($saved_with_hidden, array('wp-9002', 'wp-9001', 'wp-9002', 'unknown-game'), $visible);
    click_check($new_order === array('wp-9002', 'hidden-game', 'wp-9001', 'native-vukov-vez'), 'Hidden positions survive a reorder and new games are appended');
    $ordered_names = array_column(dnevne_igrice_sort_catalogue($names, $new_order), 'name');
    click_check($ordered_names === array('Anagram', 'Žirafa', 'Vukov vez'), 'Only visible games appear in the saved order');
    update_option(DNEVNE_IGRICE_CATALOGUE_ORDER_OPTION, $manual, false);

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
    $_GET = array('tab' => 'redosled');
    ob_start(); DI_Game_Dashboard::render(); $settings = ob_get_clean();
    click_check(strpos($settings, 'di_save_catalogue_order') !== false && strpos($settings, 'data-order-list') !== false, 'The catalogue settings offer manual reordering');
    $first_row = strpos($settings, 'data-order-id="' . esc_attr($manual[0]) . '"');
    $second_row = strpos($settings, 'data-order-id="' . esc_attr($manual[1]) . '"');
    click_check($first_row !== false && $second_row !== false && $first_row < $second_row, 'The admin and public catalogue use the same saved order');
} finally {
    foreach (array($a, $b) as $actor) { $wpdb->delete($table, array('visitor_key' => $actor_key($actor))); }
    if ($previous_order === null) { delete_option(DNEVNE_IGRICE_CATALOGUE_ORDER_OPTION); }
    else { update_option(DNEVNE_IGRICE_CATALOGUE_ORDER_OPTION, $previous_order, false); }
    if ($previous_popularity === false) { delete_transient(DI_Catalogue_Clicks::POPULARITY_CACHE); }
    else { set_transient(DI_Catalogue_Clicks::POPULARITY_CACHE, $previous_popularity, 10 * MINUTE_IN_SECONDS); }
}
echo "PASS catalogue analytics, browser deduplication, periods, validation, privacy, outbound attribution and configured order.\n";
