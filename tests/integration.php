<?php
// Run against an isolated local/development WordPress installation.
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
$root = getenv('WP_ROOT');
if (!$root || !is_file($root . '/wp-load.php')) {
    fwrite(STDERR, "Set WP_ROOT to an isolated WordPress installation.\n");
    exit(1);
}
require $root . '/wp-load.php';
if (!in_array(wp_get_environment_type(), array('local', 'development'), true)) {
    fwrite(STDERR, "Refusing to run against a live installation.\n");
    exit(1);
}
require_once ABSPATH . 'wp-admin/includes/plugin.php';
$manifest = json_decode(file_get_contents(dirname(__DIR__) . '/plugins.json'), true);
$checks = 0;
function verify_suite($condition, $message) {
    global $checks;
    ++$checks;
    if (!$condition) {
        throw new RuntimeException($message);
    }
}
foreach ($manifest as $slug=>$plugin) {
    if ($plugin['type'] === 'migration') {
        continue;
    }
    $file = $slug . '/' . $plugin['entry'];
    verify_suite(is_plugin_active($file), 'Plugin active: ' . $slug);
    $pages_before = get_posts(array('post_type'=>'page', 'post_status'=>'any', 'numberposts'=>-1, 'fields'=>'ids'));
    do_action('activate_' . $file, false);
    $pages_after = get_posts(array('post_type'=>'page', 'post_status'=>'any', 'numberposts'=>-1, 'fields'=>'ids'));
    verify_suite(count($pages_before) === count($pages_after), 'Activation does not duplicate pages: ' . $slug);
}
verify_suite(count(DI_Game_Hub::geographic_games()) === 5, 'Five geography games');
verify_suite(isset(DI_Game_Hub::games()['trag-krune']), 'Trag krune registered with the hub');
verify_suite(isset(DI_Game_Hub::games()['oko-kustosa']), 'Oko kustosa registered with the hub');
verify_suite(isset(DI_Game_Hub::games()['vukov-vez']), 'Vukov vez registered with the hub');
$catalogue = dnevne_igrice_page_id();
$uses_slim = defined('SLIM_SEO_VER') && !defined('WPSEO_VERSION');
$description_field = $uses_slim ? 'slim_seo' : '_yoast_wpseo_metadesc';
$saved_description = get_post_meta($catalogue, $description_field, true);
$had_description = metadata_exists('post', $catalogue, $description_field);
$editor_description = 'Igraj sudoku i kvizove na srpskom svakog dana.';
try {
    update_post_meta($catalogue, $description_field, $uses_slim ? array('description'=>$editor_description) : $editor_description);
    verify_suite(dnevne_igrice_catalogue_description() === $editor_description, 'The homepage uses the saved SEO description');
} finally {
    if ($had_description) {
        update_post_meta($catalogue, $description_field, $saved_description);
    } else {
        delete_post_meta($catalogue, $description_field);
    }
}
verify_suite(TK_Daily::ready(), 'Trag krune tables installed');
TK_Content::install();
$records = TK_Content::records();
verify_suite(count($records) >= 16, 'Bundled rulers migrated to the editorial bank');
verify_suite(TK_Content::records() === $records, 'Reading editorial content is idempotent');
foreach (range(0, 15) as $offset) {
    $date = (new DateTimeImmutable('2026-11-28'))->modify('+' . $offset . ' days')->format('Y-m-d');
    $ruler = TK_Content::for_date($date);
    verify_suite(is_array($ruler) && count($ruler['questions']) === 4, 'Four follow-up questions: ' . $date);
    verify_suite(count(array_unique(array_merge(array($ruler['name']), $ruler['decoys']))) === 4, 'Distinct portrait choices: ' . $date);
    verify_suite(is_file(WP_PLUGIN_DIR . '/trag-krune/assets/portreti/' . $ruler['image']), 'Bundled portrait exists: ' . $date);
    verify_suite(!empty($ruler['source_url']) && !empty($ruler['fact']['url']), 'Portrait and fact sources: ' . $date);
    foreach ($ruler['questions'] as $question) {
        verify_suite(count(array_unique(array_merge(array($question[1]), $question[2]))) === 4, 'Distinct answer choices');
    }
}
$summary = DI_Daily_Scores::summarize(array('one'=>20, 'two'=>20, 'three'=>40, 'four'=>60), 'four', 60);
verify_suite($summary['count'] === 4 && $summary['histogram'][2] === 2 && $summary['histogram'][4] === 1 && $summary['histogram'][6] === 1,
    'Histogram counts preserve the full population');
verify_suite($summary['compared'] === 3 && $summary['percent'] === 100.0, 'Comparison excludes the current player');
verify_suite(!has_action('snd_after_public_ranking', array('DI_Daily_Scores','demo')), 'Demo ranking removed');
$today = new DateTimeImmutable('today', new DateTimeZone('Europe/Belgrade'));
$art = OKO_Game::round($today);
verify_suite(count($art['questions']) === 4, 'Oko kustosa has four daily questions');
verify_suite(is_file(WP_PLUGIN_DIR . '/oko-kustosa/slike/' . $art['work']['id'] . '.webp'), 'Daily artwork is packaged');
verify_suite(count(VV_Store::daily($today->format('Y-m-d'))) === 10, 'Vukov vez selects ten words');
echo 'PASS ' . $checks . " shared WordPress checks.\n";
