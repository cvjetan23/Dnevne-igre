<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/majstor-mehanizama-v4.php', array(
    'story' => array(
        'sr' => 'Šara na tamnoj komodi prekida se uz dve plitke fuge na susednim stranicama.',
        'en' => 'The dark cabinet has two shallow seams on adjacent faces.',
    ),
    'hint' => array(
        'sr' => 'Ispitaj plitke spojeve na prednjoj i desnoj strani. Da li jedna fioka pravi mesto drugoj?',
        'en' => 'Inspect the front and right seams. Does one drawer make space for the other?',
    ),
));
