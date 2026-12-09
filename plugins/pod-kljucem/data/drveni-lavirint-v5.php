<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/drveni-lavirint-v4.php', array(
    'story' => array(
        'sr' => 'Prednja ploča izgleda kao intarzija. Uski useci u drvetu otkrivaju da jedan detalj ima hod po dve ose.',
        'en' => 'The front looks like inlay. Shallow channels in the wood let one piece travel along two axes.',
    ),
    'hint' => array(
        'sr' => 'Povuci ručicu po udubljenom kanalu i prati ga do krajnje oznake.',
        'en' => 'Drag the small grip along the recessed channel toward the end mark.',
    ),
));
