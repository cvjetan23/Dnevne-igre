<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/slovoslagaceva-kaseta.php', array(
    'story' => array(
        'sr' => 'Stara slovoslagačeva kaseta ima dve tanke letvice iznad plitkog kanala. U uglu je mali brojač otisaka.',
        'en' => 'The old type case has two inlaid strips above a shallow channel and a small imprint counter.',
    ),
    'hint' => array(
        'sr' => 'Počni od drvenih hvatišta na letvicama. Prati kako se put sonde menja dok ih poravnavaš.',
        'en' => 'Start with the wooden grips. Watch how the probe path changes as you align the strips.',
    ),
));
