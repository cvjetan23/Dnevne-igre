<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/alhemicareva-tajna-v4.php', array(
    'story' => array(
        'sr' => 'Tanke pruge obilaze svetli relikvijar. Samo mali simboli otkrivaju da su dva obruča odvojena od kućišta.',
        'en' => 'Fine bands surround the light-colored reliquary. Small marks show that two rings turn separately.',
    ),
    'hint' => array(
        'sr' => 'Potraži proreze na obručima i vidi gde mogu da se poravnaju sa prednjom pločicom.',
        'en' => 'Find the notches on the bands and see where they align with the front plate.',
    ),
));
