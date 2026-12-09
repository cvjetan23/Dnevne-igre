<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/vezba-tajna-casovnicara-v4.php', array(
    'story' => array(
        'sr' => 'Iz plitkog ležišta na drvenom obruču viri samo glava zatika.',
        'en' => 'Only the head of the peg projects from the wooden collar.',
    ),
    'hint' => array(
        'sr' => 'Izaberi čekić i blago potisni zatik sa urezom.',
        'en' => 'Choose the hammer and tap the marked peg inward.',
    ),
));
