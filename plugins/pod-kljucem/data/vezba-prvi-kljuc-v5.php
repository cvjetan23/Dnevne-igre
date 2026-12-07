<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/vezba-prvi-kljuc-v4.php', array(
    'story' => array(
        'sr' => 'Kožni povez ima malu pomičnu traku uvučenu u ivicu.',
        'en' => 'The leather-bound cover has a small strip recessed in its edge.',
    ),
    'hint' => array(
        'sr' => 'Rukom pomeri traku na desnoj ivici poveza. Ispod nje se nalazi kopča.',
        'en' => 'Use your hand to shift the strip on the right edge of the binding. Look underneath for the clasp.',
    ),
));
