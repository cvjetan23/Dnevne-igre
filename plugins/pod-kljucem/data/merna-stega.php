<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::puzzle('merna-stega', 'gauge-clamp', 'copper', 'compass', array(
    'title' => array('sr' => 'Merna stega', 'en' => 'The measuring clamp'),
    'story' => array('sr' => 'Merilo je ostalo u ulošku ispod stege. Navoj podiže čeljust, a prorez merne letve određuje kuda može da prođe zaporni klin.', 'en' => 'The gauge is still in its cradle beneath the clamp. The screw lifts the jaw, and a slot in the scale sets where the keeper can pass.'),
    'inscription' => array('sr' => 'Rastereti letvu pre pomeranja. Merilo se otvara izvan nosača.', 'en' => 'Unload the scale before shifting it. The gauge opens outside the frame.'),
    'hint' => array('sr' => 'Posmatraj čeljust dok okrećeš točak. Navoj je podiže sve dok njen zub sasvim ne napusti letvu.', 'en' => 'Watch the jaw as you turn the wheel. The thread lifts it until its tooth has entirely cleared the scale.'),
    'artifact' => array('sr' => 'Kontrolni kompas', 'en' => 'The inspection compass'),
), array('MERILO  ·  04', 'RADIONICA'), array(
    PK_Recipe::part('wheel', 'Točak vretena', 'Spindle wheel', 'rotator', array(0,1.28,-.10), array(.67,.13,.67), 4, 'y', -2 * M_PI),
    PK_Recipe::part('rule', 'Merna letva', 'Scale bar', 'slider', array(.36,.33,0), array(.24,.40,1.98), 2, 'z', .68),
    PK_Recipe::part('catch', 'Poprečni klin uloška', 'Cartridge keeper', 'slider', array(.075,.335,-.30), array(.12,.11,.13), 1, 'x', .60),
    PK_Recipe::part('carriage', 'Uložak sa merilom', 'Gauge cradle', 'slider', array(0,-.42,1.28), array(2.15,.73,.14), 3, 'z', 1.50),
    PK_Recipe::part('cover', 'Korica merila', 'Gauge cover', 'hinge', array(0,-.182,.46), array(1.48,.085,.84), 1, 'x', -1.46, array(0,0,-.42)),
), array_merge(
    PK_Recipe::holds('rule', array(1,2), array('wheel' => 4)),
    PK_Recipe::holds('catch', array(1), array('rule' => 2)),
    PK_Recipe::holds('carriage', array(1,2,3), array('catch' => 1)),
    PK_Recipe::holds('cover', array(1), array('carriage' => 3))
), array('cover' => 1), array(
    'https://www.craftsmanspace.com/free-projects/wooden-puzzle-box-plan.html',
    'https://www.puzzlehub.org/tutorials/puzzle-modeling',
));
