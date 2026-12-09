<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/zaboravljeni-sef-v4.php', array(
    'story' => array(
        'sr' => 'Tri tamna točka leže u udubljenjima čeličnih vrata. Na kućištu je sačuvan trag prethodnog vlasnika.',
        'en' => 'Three dark dials sit recessed in the steel door. The original owner left a mark on the case.',
    ),
    'hint' => array(
        'sr' => 'Pogledaj rimsku oznaku na poleđini i njen raspored prenesi na točkove.',
        'en' => 'Read the Roman marks on the back and transfer their order to the dials.',
    ),
));
