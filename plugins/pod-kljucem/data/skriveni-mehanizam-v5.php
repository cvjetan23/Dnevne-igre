<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/skriveni-mehanizam-v4.php', array(
    'story' => array(
        'sr' => 'U zatvorenoj arhivarskoj komodi vidi se samo kraj vezice i nekoliko spojeva na hrastu.',
        'en' => 'A cord peeks through a small joint in the closed oak archive cabinet.',
    ),
    'hint' => array(
        'sr' => 'Pronađi otvor u prednjem okviru. Okreni komodu da proveriš i zadnji spoj fioke.',
        'en' => 'Find the opening in the front frame. Turn the cabinet to inspect the rear joint of the drawer as well.',
    ),
));
