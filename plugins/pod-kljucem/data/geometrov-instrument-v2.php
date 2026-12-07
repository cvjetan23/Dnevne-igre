<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/geometrov-instrument.php', array(
    'story' => array(
        'sr' => 'Dve kapice i uska bočna letvica utopljene su u lice kućišta geometrovog instrumenta.',
        'en' => 'Two caps and a slender side strip sit flush against the survey instrument case.',
    ),
    'hint' => array(
        'sr' => 'Ispitaj tanku bočnu letvicu. Njeni krajevi se povlače sa putanje dve kapice.',
        'en' => 'Inspect the thin strip on the side. Its ends move out of both cap paths.',
    ),
));
