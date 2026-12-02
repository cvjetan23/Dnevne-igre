<?php
// Temporarily publish game fixtures only inside an isolated test WordPress.
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
$root = getenv('WP_ROOT');
if (!$root || !is_file($root . '/wp-load.php')) { exit(1); }
require $root . '/wp-load.php';
if (!in_array(wp_get_environment_type(), array('local', 'development'), true)) { exit(1); }
if (!class_exists('DI_Game_Hub')) { exit(1); }
$key = 'di_repository_test_status_backup';
$op = $argv[1] ?? '';
if ($op === 'enable') {
    if (get_option($key, null) !== null) {
        fwrite(STDERR, "Test fixture already enabled. Restore it before starting another run.\n");
        exit(1);
    }
    $saved = array();
    foreach (DI_Game_Hub::games() as $slug=>$game) {
        $name = DI_Game_Hub::STATUS_OPTION . '_' . $slug;
        $saved[$name] = get_option($name, null);
    }
    add_option($key, $saved, '', false);
    foreach ($saved as $name=>$value) { update_option($name, 'active', false); }
} elseif ($op === 'restore') {
    $saved = get_option($key, null);
    if (!is_array($saved)) { exit(1); }
    foreach ($saved as $name=>$value) {
        if ($value === null) { delete_option($name); }
        else { update_option($name, $value, false); }
    }
    delete_option($key);
} else { exit(1); }
echo 'Isolated game fixture: ' . $op . ".\n";
