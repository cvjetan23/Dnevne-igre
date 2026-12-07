<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

$reader = PK_Recipe::part('reader', 'Merna sonda', 'Register probe', 'slider', array(0,.72,.84), array(.135,.15,.14), 3, 'z', -1.29);
$reader = PK_Recipe::crossing($reader, 0, 1, array('near-type' => 1));
$reader = PK_Recipe::crossing($reader, 1, 2, array('far-type' => 2));

return PK_Recipe::puzzle('slovoslagaceva-kaseta', 'typecase', 'walnut', 'scroll', array(
    'title' => array('sr' => 'Slovoslagačeva kaseta', 'en' => 'The compositor’s case'),
    'story' => array('sr' => 'Pre nego što kaseta krene, merna sonda mora da prođe kroz dva različito zasečena sloga. Na kućištu je i brojač otisaka sa sopstvenom osovinom.', 'en' => 'The register probe must pass through two differently notched type bars before the tray can move. The case also carries an impression counter on its own axle.'),
    'inscription' => array('sr' => 'Prati srebrnu vođicu. Useci su na različitim mestima u dva sloga.', 'en' => 'Follow the silver guide. The two type bars have their cutouts in different places.'),
    'hint' => array('sr' => 'Pogledaj gde je sonda u odnosu na prvi usek. Svaki slog klizi poprečno preko njene vođice.', 'en' => 'Compare the probe with the first cutout. Each type bar slides across its guide.'),
    'artifact' => array('sr' => 'Probni otisak', 'en' => 'A proof print'),
), array('I  ·  II', 'REGISTAR'), array(
    PK_Recipe::part('near-type', 'Prednji slog', 'Near type bar', 'slider', array(0,.72,.625), array(1.92,.16,.15), 2, 'x', .68),
    PK_Recipe::part('far-type', 'Zadnji slog', 'Far type bar', 'slider', array(0,.72,.197), array(1.92,.16,.15), 2, 'x', -.68),
    $reader,
    PK_Recipe::part('latch', 'Poprečni zasun', 'Cross bolt', 'slider', array(-.65,.965,-.27), array(1.50,.105,.08), 1, 'x', .63),
    PK_Recipe::part('tray', 'Kaseta sa otiskom', 'Proof tray', 'slider', array(0,-.15,1.36), array(2.78,.91,.13), 2, 'z', 1.20),
    PK_Recipe::part('counter', 'Brojač otisaka', 'Impression counter', 'rotator', array(1.07,.77,-.95), array(.48,.15,.48), 3, 'y', -4.71238898038469),
), array_merge(
    PK_Recipe::holds('latch', array(1), array('reader' => 3)),
    PK_Recipe::holds('tray', array(1,2), array('latch' => 1))
), array('tray' => 2), array(
    'https://brucevineywoodenpuzzles.wordpress.com/',
    'https://www.craftsmanspace.com/free-projects/wooden-puzzle-box-plan.html',
    'https://diypuzzles.wordpress.com/category/puzzle-boxes/',
));
