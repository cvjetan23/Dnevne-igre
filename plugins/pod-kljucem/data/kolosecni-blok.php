<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/includes/recipe.php';

return PK_Recipe::puzzle('kolosecni-blok', 'rail-block', 'steel', 'key', array(
    'title' => array('sr' => 'Kolosečni blok', 'en' => 'The railway block'),
    'story' => array('sr' => 'Stari uređaj je čuvao ključ dežurne stanice. Jedan metalni žeton putuje po koloseku i nosi zasečenu letvu koja upravlja fiokom na kraju uređaja.', 'en' => 'An old block instrument keeps the station key. The captive token travels along the track and carries a notched strip that governs the end drawer.'),
    'inscription' => array('sr' => 'Od ulaznog ležišta do izlaznog. Poravnaj oba kraja mosta i prati letvu ispod žetona.', 'en' => 'From the entry cradle to the exit cradle. Line up both ends of the bridge and follow the strip beneath the token.'),
    'hint' => array('sr' => 'Pogledaj mali klin uz poprečni most. Izvučen klin oslobađa most da klizne do koloseka.', 'en' => 'Inspect the small pin beside the transverse bridge. Pulling it frees the bridge to slide into the track.'),
    'artifact' => array('sr' => 'Ključ dežurne stanice', 'en' => 'The station key'),
), array('ULAZ  ·  IZLAZ', 'BLOK 06'), array(
    PK_Recipe::part('bridge-pin', 'Klin mosta', 'Bridge pin', 'slider', array(.25,.95,.23), array(.18,.105,.095), 1, 'x', .53),
    PK_Recipe::part('bridge', 'Poprečni most', 'Transverse bridge', 'slider', array(0,.69,.70), array(.28,.14,1.08), 2, 'z', -.54),
    PK_Recipe::part('token', 'Žeton na vođici', 'Captive token', 'slider', array(-.64,.68,.16), array(.215,.142,.18), 4, 'x', 1.28),
    PK_Recipe::part('interlock', 'Zasun izlaznog ležišta', 'Exit cradle bolt', 'slider', array(.64,.505,.48), array(.138,.11,.12), 1, 'z', .61),
    PK_Recipe::part('drawer', 'Bočna fioka', 'End drawer', 'slider', array(2.08,-.40,0), array(.14,.59,1.78), 2, 'x', .96),
), array_merge(
    PK_Recipe::holds('bridge', array(1,2), array('bridge-pin' => 1)),
    PK_Recipe::holds('token', array(2), array('bridge' => 2)),
    PK_Recipe::holds('interlock', array(1), array('token' => 4)),
    PK_Recipe::holds('drawer', array(1,2), array('interlock' => 1))
), array('drawer' => 2), array(
    'https://www.craftsmanspace.com/free-projects/wooden-puzzle-box-plan.html',
    'https://brucevineywoodenpuzzles.wordpress.com/',
));
