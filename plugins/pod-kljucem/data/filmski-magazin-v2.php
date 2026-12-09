<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/filmski-magazin.php', array(
    'story' => array(
        'sr' => 'Na plitkom filmskom magazinu nalaze se okrugla čaura i tanka oznaka transportnog osigurača.',
        'en' => 'A round sleeve and a thin transport mark sit in the face of the film magazine.',
    ),
    'hint' => array(
        'sr' => 'Pogledaj tanki osigurač kraj okruglog ležišta. Točak dobija slobodan hod kad ga izvučeš.',
        'en' => 'Look at the narrow catch next to the round housing. Pull it out to free the wheel.',
    ),
));
