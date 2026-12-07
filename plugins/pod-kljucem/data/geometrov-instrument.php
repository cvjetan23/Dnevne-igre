<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::puzzle('geometrov-instrument', 'survey-case', 'copper', 'compass', array(
    'title' => array('sr' => 'Geometrov instrument', 'en' => 'The surveyor’s instrument'),
    'story' => array('sr' => 'Geometar je kompas prenosio u vođenom ulošku. Dva klina drže obrtni prsten, a dva njegova uha mogu da prođu kroz kućište samo u uspravnom položaju.', 'en' => 'The surveyor carried a compass in a captive cartridge. Two pins hold the rotating collar, and its two lugs can pass through the housing only when vertical.'),
    'inscription' => array('sr' => 'Četvrt kruga. Uha moraju stati u uspravne prolaze. Poklopac uloška se otvara tek izvan kućišta.', 'en' => 'A quarter turn. The lugs must fit the vertical passages. The cartridge lid opens outside the housing.'),
    'hint' => array('sr' => 'Prati zaštitnu viljušku sa strane: njeni krajevi su ispred putanje dva klina.', 'en' => 'Trace the safety fork on the side: its ends lie in front of the two pins’ travel.'),
    'artifact' => array('sr' => 'Geometrov kompas', 'en' => 'The surveyor’s compass'),
), array('0°  ·  90°', '↑  ·  ↓'), array(
    PK_Recipe::part('fork', 'Zaštitna viljuška', 'Safety fork', 'slider', array(1.23,.11,1.61), array(.116,2.52,.11), 1, 'x', .32),
    PK_Recipe::part('upper-pin', 'Gornji zadržani klin', 'Upper captive pin', 'slider', array(0,1.13,1.60), array(.111,.33,.115), 1, 'y', .245),
    PK_Recipe::part('lower-pin', 'Donji zadržani klin', 'Lower captive pin', 'slider', array(0,-.91,1.60), array(.111,.33,.115), 1, 'y', -.245),
    PK_Recipe::part('collar', 'Bajonetni prsten', 'Bayonet collar', 'rotator', array(0,.11,1.49), array(1.95,1.95,.23), 3, 'z', M_PI_2),
    PK_Recipe::part('carrier', 'Ručka vođenog uloška', 'Captive cartridge handle', 'slider', array(0,.11,1.66), array(.35,.17,.21), 3, 'z', 1.56),
    PK_Recipe::part('cover', 'Unutrašnji poklopac', 'Inner cover', 'hinge', array(0,.56,.60), array(1.27,.1,.80), 1, 'x', -1.49, array(0,0,-.4)),
), array_merge(
    PK_Recipe::holds('upper-pin', array(1), array('fork' => 1)),
    PK_Recipe::holds('lower-pin', array(1), array('fork' => 1)),
    PK_Recipe::holds('collar', array(1,2,3), array('upper-pin' => 1, 'lower-pin' => 1)),
    PK_Recipe::holds('carrier', array(1,2,3), array('collar' => 3)),
    PK_Recipe::holds('cover', array(1), array('carrier' => 3))
), array('cover' => 1), array(
    'https://www.printables.com/model/345982-print-in-place-twisty-puzzle-box',
    'https://github.com/revk/PuzzleBox',
    'https://www.puzzlehub.org/tutorials/puzzle-modeling',
));
