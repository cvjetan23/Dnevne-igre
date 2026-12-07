<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::puzzle('signalna-skrinja', 'signalbox', 'steel', 'key', array(
    'title' => array('sr' => 'Signalna škrinja', 'en' => 'The signal chest'),
    'story' => array('sr' => 'Dve signalne ručice preko ekscentara povlače odvojene spone. Izborna greda pušta samo onu sponu čiji je zub poravnat sa prorezom.', 'en' => 'Two signal handles pull separate rods through eccentric pins. The selector bar only admits a rod whose tooth lines up with a slot.'),
    'inscription' => array('sr' => 'I · LEVO / III · DESNO. Uske srebrne spojnice ispod ručica vode do dva prihvata poklopca.', 'en' => 'I · LEFT / III · RIGHT. The narrow steel links below the handles lead to the lid’s two catches.'),
    'hint' => array('sr' => 'Izvuci osigurač iz srednjeg useka pre nego što pomeriš izbornu gredu. Posmatraj zub spojnice kroz njene otvore.', 'en' => 'Withdraw the stop from the middle notch before shifting the selector bar. Watch a rod’s tooth through the slots.'),
    'artifact' => array('sr' => 'Ključ signaliste', 'en' => 'The signalkeeper’s key'),
), array('I  ·  L', 'III  ·  R'), array(
    PK_Recipe::part('stop', 'Osigurač izborne grede', 'Selector stop', 'slider', array(-.25,.77,.62), array(.09,.095,.30), 1, 'z', .28),
    PK_Recipe::part('selector', 'Izborna greda', 'Route selector', 'slider', array(0,.77,.44), array(2.98,.145,.15), 3, 'x', .63),
    PK_Recipe::part('west-signal', 'Leva signalna ručica', 'Left signal handle', 'rotator', array(-.94,.91,.98), array(.57,.12,.57), 3, 'y', -M_PI),
    PK_Recipe::part('east-signal', 'Desna signalna ručica', 'Right signal handle', 'rotator', array(.94,.91,.98), array(.57,.12,.57), 3, 'y', -M_PI),
    PK_Recipe::part('lid', 'Poklopac signalne škrinje', 'Signal chest lid', 'hinge', array(0,.62,-.73), array(3.4,.15,1.39), 1, 'x', -1.48, array(0,0,-.695)),
), array_merge(
    PK_Recipe::holds('selector', array(1,2,3), array('stop' => 1)),
    PK_Recipe::holds('west-signal', array(1,2), array('selector' => 1)),
    PK_Recipe::holds('east-signal', array(1,2), array('selector' => 3)),
    PK_Recipe::holds('lid', array(1), array('west-signal' => 3, 'east-signal' => 3))
), array('lid' => 1), array(
    'https://brucevineywoodenpuzzles.wordpress.com/',
    'https://karakuri.gr.jp/en/about-karakuri/',
    'https://www.craftsmanspace.com/free-projects/free-mechanical-3d-puzzles.html',
));
