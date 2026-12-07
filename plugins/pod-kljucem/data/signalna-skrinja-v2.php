<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/signalna-skrinja.php', array(
    'story' => array(
        'sr' => 'U zatvorenoj škrinji vide se dva kružna diska i mala letvica između njih. Pruge na poklopcu vode do saobraćajnih oznaka.',
        'en' => 'Two round dials and a narrow strip sit in the closed chest. Fine lines lead toward the signal markings.',
    ),
    'hint' => array(
        'sr' => 'Pronađi kratki osigurač uz izbornu letvu. Pomeranjem letve menja se koji disk ima slobodan hod.',
        'en' => 'Find the short catch next to the selector. Moving the selector frees one of the dials.',
    ),
));
