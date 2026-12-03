<?php
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/rounds.php';
remove_action('wp_head', 'wp_site_icon', 99);
$today = OKO_Game::today();
$round = OKO_Rounds::round(OKO_Rounds::identity(true),$today);
$painting_file = 'slike/' . $round['work']['id'] . '.webp';
$painting = oko_asset($painting_file);
$dimensions = getimagesize(dirname(__DIR__) . '/' . $painting_file);
$config = array('id' => $round['work']['id'], 'date' => $round['date'], 'year' => (int) $today->format('Y'),
    'state'=>rest_url('oko-kustosa/v1/partija'),'nonce'=>is_user_logged_in()?wp_create_nonce('wp_rest'):'','token'=>OKO_Rounds::token(OKO_Rounds::identity(),$round['date']),
    'questions' => $round['questions'], 'answer' => rest_url('oko-kustosa/v1/odgovor'));
foreach ($config['questions'] as &$question) {
    foreach ($question['options'] as &$option) {
        unset($option['legacy']);
    }
    unset($option);
}
unset($question);
$months = array('January'=>'januar','February'=>'februar','March'=>'mart','April'=>'april','May'=>'maj','June'=>'jun',
    'July'=>'jul','August'=>'avgust','September'=>'septembar','October'=>'oktobar','November'=>'novembar','December'=>'decembar');
$date = strtr($today->format('j. F Y.'), $months);
?><!doctype html>
<html lang="sr-Latn">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>
(() => {
    let theme;
    try { theme = localStorage.getItem('dnevne-igrice-tema'); } catch {}
    document.documentElement.dataset.okoTheme = theme === 'dark' || theme === 'light'
        ? theme : (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
})();
</script>
<link rel="icon" type="image/png" sizes="192x192" href="<?php echo esc_url(oko_asset('assets/favicon.png')); ?>">
<link rel="apple-touch-icon" href="<?php echo esc_url(oko_asset('assets/favicon.png')); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class('oko-body'); ?>>
<?php wp_body_open(); ?>
<div id="oko-kustosa">
    <header class="oko-top">
        <div class="oko-wrap"<?php if(class_exists('DI_Accounts')) echo ' data-di-header'; ?>>
            <a class="oko-brand" href="<?php echo esc_url(get_permalink()); ?>"><?php oko_logo(); ?></a>
            <?php if(class_exists('DI_Accounts')) DI_Accounts::menu_toggle('di-oko-menu'); ?>
            <div id="di-oko-menu" class="di-menu-panel"><div class="di-header-actions">
            <?php do_action('dnevne_igre_account_navigation'); ?>
            <button class="oko-theme" type="button" data-oko="theme" aria-label="Uključi tamnu temu" hidden>
                <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true" focusable="false">
                    <path class="oko-moon" d="M20.5 15A8.8 8.8 0 0 1 9 3.5 8.8 8.8 0 1 0 20.5 15Z"/>
                    <g class="oko-sun"><circle cx="12" cy="12" r="4"/><path d="M12 1.5v3m0 15v3M1.5 12h3m15 0h3M4.6 4.6l2.2 2.2m10.4 10.4 2.2 2.2m0-14.8-2.2 2.2M6.8 17.2l-2.2 2.2"/></g>
                </svg>
            </button>
            </div></div>
        </div>
    </header>
    <main class="oko-wrap" id="oko-sadrzaj">
        <div class="oko-header">
            <h1>Pogledaj umetninu dana <span class="oko-sr">– Oko kustosa</span></h1>
            <time class="oko-date" datetime="<?php echo esc_attr($round['date']); ?>"><?php echo esc_html($date); ?></time>
        </div>
        <div class="oko-grid">
            <figure>
                <div class="oko-mat"><div class="oko-frame"><img class="oko-art" data-oko="painting" src="<?php echo esc_url($painting); ?>" alt="Umetnina dana" width="<?php echo (int) $dimensions[0]; ?>" height="<?php echo (int) $dimensions[1]; ?>" fetchpriority="high"></div></div>
                <figcaption><span data-oko="caption">Umetnina dana</span><button type="button" class="oko-link" data-oko="zoom" hidden>Uvećaj sliku</button></figcaption>
            </figure>
            <section class="oko-quiz" data-oko="quiz" aria-label="Pitanja o umetnini">
                <p>Odgovori na četiri pitanja o delu.</p>
                <noscript>Uključi JavaScript za igranje kviza.</noscript>
            </section>
        </div>
    </main>
    <footer class="oko-footer">
        <div class="oko-wrap">
            <a class="oko-brand" href="<?php echo esc_url(get_permalink()); ?>"><?php oko_logo(); ?></a>
            <div class="oko-footer-policy">
                <button type="button" class="oko-link" data-oko="privacy-button" aria-haspopup="dialog" aria-controls="oko-privacy" hidden>Politika privatnosti</button>
                <noscript><a href="<?php echo esc_url(oko_home() . 'politika-privatnosti/'); ?>">Politika privatnosti</a></noscript>
            </div>
            <a class="oko-author" href="https://cvjetan.dev/" aria-label="Đorđe Cvjetan, cvjetan.dev"><img width="34" height="34" src="<?php echo esc_url(oko_asset('assets/cvjetan.png')); ?>" alt=""> cvjetan.dev</a>
        </div>
    </footer>
    <dialog data-oko="dialog" aria-labelledby="oko-dialog-title">
        <form method="dialog" class="oko-dialog-top"><strong id="oko-dialog-title">Umetnina dana</strong><button class="oko-link" autofocus>Zatvori</button></form>
        <img data-oko="large" alt="Uvećana umetnina dana">
    </dialog>
    <dialog class="oko-privacy" id="oko-privacy" data-oko="privacy" aria-labelledby="oko-privacy-title">
        <div class="oko-privacy-body">
            <h2 id="oko-privacy-title">Politika privatnosti</h2>
            <p>Za igranje Oka kustosa nije potreban nalog. Server čuva tok partije do 30 dana. Nalog omogućava nastavak na drugom uređaju i trajnu istoriju rezultata.</p>
            <p>Odgovori se šalju serveru radi provere i izračunavanja rezultata. Igra ih ne upisuje u bazu. Hosting može da evidentira tehničke podatke o poseti, poput IP adrese i vremena zahteva.</p>
            <p>Za informacije o Google analitici i kontaktu pogledaj <a href="<?php echo esc_url(oko_home() . 'politika-privatnosti/'); ?>">politiku privatnosti Dnevnih igara</a>.</p>
            <form method="dialog"><button class="oko-button" autofocus>Zatvori</button></form>
        </div>
    </dialog>
    <script type="application/json" id="oko-podaci"><?php echo wp_json_encode($config, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
</div>
<?php wp_footer(); ?>
</body>
</html>
