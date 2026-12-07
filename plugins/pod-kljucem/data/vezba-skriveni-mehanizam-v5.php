<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/vezba-skriveni-mehanizam-v4.php', array(
    'story' => array(
        'sr' => 'Ćošak drvene kutije krije udubljene okove. U prednjem otvoru vidi se deo vezice.',
        'en' => 'The wooden case has recessed fittings and a small opening showing a piece of cord.',
    ),
    'hint' => array(
        'sr' => 'Ispitaj urez šrafa na poleđini i vidljivi kraj vezice napred. Za svaki spoj izaberi odgovarajući alat.',
        'en' => 'Find the slotted screw on the back and the piece of cord at the front. Choose the tool that fits each.',
    ),
));
