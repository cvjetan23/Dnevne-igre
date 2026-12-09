<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/tajna-casovnicara-v4.php', array(
    'story' => array(
        'sr' => 'U bakarnom astrolabu mali točak viri iz uokvirenog čela. Zvezdana šara se nastavlja na gornju ivicu.',
        'en' => 'A small dial sits in the framed face of the copper astrolabe. Its star motif continues around the upper rim.',
    ),
    'hint' => array(
        'sr' => 'Okreni mali prednji točak i pogledaj kako se menja spoj uz susednu pločicu.',
        'en' => 'Turn the small front dial and look for a change beside the adjacent plate.',
    ),
));
