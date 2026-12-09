<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/merna-stega.php', array(
    'story' => array(
        'sr' => 'Na instrumentu se vide mali točak, uvučena merna letva i plitak spoj na postolju.',
        'en' => 'The instrument has a small handwheel, a recessed rule and a narrow seam in its base.',
    ),
    'hint' => array(
        'sr' => 'Okreni točak iznad proreza i gledaj kada čeljust napravi dovoljno mesta za letvu.',
        'en' => 'Turn the wheel above the slot and watch for the jaw to clear the rule.',
    ),
));
