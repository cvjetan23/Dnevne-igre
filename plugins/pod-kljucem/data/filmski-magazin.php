<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::puzzle('filmski-magazin', 'film-magazine', 'steel', 'film', array(
    'title' => array('sr' => 'Filmski magazin', 'en' => 'The film magazine'),
    'story' => array('sr' => 'Transportni klin drži točak magazina. U prvom delu okreta pratilac miruje, a zatim ga breg podigne i omogući izvlačenje zapora kasete.', 'en' => 'A transport pin holds the magazine wheel. The follower waits through the first part of the turn, then the cam raises it and lets the cassette bolt withdraw.'),
    'inscription' => array('sr' => '16 mm. Prati visinu metalne staze ispod pratioca. Zaštita trake se otvara tek izvan ležišta.', 'en' => '16 mm. Follow the height of the metal track beneath the follower. The film shield opens once clear of the housing.'),
    'hint' => array('sr' => 'Izvuci transportni klin iz oboda točka. Ravni deo brega daje slobodan hod, pre nego što dođe rampa.', 'en' => 'Withdraw the transport pin from the wheel rim. The flat part of the cam gives it free travel before the ramp arrives.'),
    'artifact' => array('sr' => 'Razvijena filmska traka', 'en' => 'A strip of developed film'),
), array('16 MM  ·  MAGAZIN', 'NAMOTAJ'), array(
    PK_Recipe::part('safety', 'Transportni klin', 'Transport pin', 'slider', array(-.232,.55,.21), array(.22,.091,.087), 1, 'x', .53),
    PK_Recipe::part('winder', 'Točak sa bregom', 'Cam wheel', 'rotator', array(-.84,.55,.21), array(1.12,.12,1.12), 4, 'y', -M_PI),
    PK_Recipe::part('pressure', 'Zapor kasete', 'Cassette bolt', 'slider', array(-.50,.80,1.09), array(.585,.18,.13), 1, 'x', -.61),
    PK_Recipe::part('cassette', 'Filmska kaseta', 'Film cassette', 'slider', array(0,-.42,1.18), array(1.95,.72,.14), 3, 'z', 1.23),
    PK_Recipe::part('shield', 'Zaštita filmske trake', 'Film shield', 'hinge', array(0,-.20,.48), array(1.62,.085,.86), 1, 'z', 1.48, array(-.78,0,0)),
), array_merge(
    PK_Recipe::holds('winder', array(1,2,3,4), array('safety' => 1)),
    PK_Recipe::holds('pressure', array(1), array('winder' => 4)),
    PK_Recipe::holds('cassette', array(1,2,3), array('pressure' => 1)),
    PK_Recipe::holds('shield', array(1), array('cassette' => 3))
), array('shield' => 1), array(
    'https://karakuri.gr.jp/en/about-karakuri/',
    'https://www.printables.com/model/345982-print-in-place-twisty-puzzle-box',
));
