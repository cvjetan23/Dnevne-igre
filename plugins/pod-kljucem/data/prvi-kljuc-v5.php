<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::concealed(require __DIR__.'/prvi-kljuc-v4.php', array(
    'story' => array(
        'sr' => 'Stolar je sakrio mali spoj u sredini prošarane prednje letvice. Pogledaj kako se drvo nastavlja oko ugla.',
        'en' => 'The joiner hid a small joint in the inlaid front strip. Look at how the grain continues around the corner.',
    ),
    'hint' => array(
        'sr' => 'Počni od prednje letvice sa prekinutom šarom. Kratak hod ostavlja drugačiji spoj na desnom boku.',
        'en' => 'Start at the front strip where the inlay breaks. A short stroke changes the joint on the right side.',
    ),
));
