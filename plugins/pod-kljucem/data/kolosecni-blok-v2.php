<?php
defined('ABSPATH') || exit;

$puzzle = require __DIR__.'/kolosecni-blok.php';
$puzzle['version'] = 2;
$puzzle['material'] = 'wood';
$puzzle['construction']['shape'] = 'covered-rail-block';
$puzzle['construction']['finish'] = 'walnut';
$puzzle['construction']['marks'] = array('BLOK 06');
$puzzle['story'] = array(
    'sr' => 'U orahovoj kutiji sa stanice ostao je dežurni ključ. Pogledaj gde se godovi prekidaju i ispitaj kako su letvice spojene.',
    'en' => 'The station key lies in this walnut box. Look for breaks in the grain and inspect how the strips fit together.',
);
$puzzle['inscription'] = array(
    'sr' => 'BLOK 06. Dve tanke crte i jedna oznaka pripadaju istoj letvici.',
    'en' => 'BLOCK 06. Two thin lines and one mark belong to the same strip.',
);
$puzzle['hint'] = array(
    'sr' => 'Probaj da pomeriš dugu letvicu sa dve tanke pruge i rombom. Pogledaj šta je njena ivica skrivala.',
    'en' => 'Try sliding the long strip with two fine lines and a diamond. Look under the edge that moves away.',
);
$puzzle['parts'][0]['label'] = array('sr' => 'Intarzirana letvica', 'en' => 'Inlaid strip');
$puzzle['parts'][1]['label'] = array('sr' => 'Poprečna pločica', 'en' => 'Crosswise tab');
$puzzle['parts'][3]['label'] = array('sr' => 'Bočna pločica', 'en' => 'Side insert');

return $puzzle;
