<?php
defined('ABSPATH') || exit;
remove_action('wp_footer', 'wp_admin_bar_render', 1000);
$preview = !empty($preview);
$permalink = get_permalink(tk_page_id()) ?: home_url('/trag-krune/');
$contact_url = home_url('/#kontakt');
$image = tk_asset('deljenje.png');
$privacy_url = get_privacy_policy_url();
$css = add_query_arg('ver', TK_VERSION, tk_asset('game.css'));
$js = add_query_arg('ver', TK_VERSION, tk_asset('game.js'));
$endpoint = $preview ? admin_url('admin-ajax.php') : rest_url(TK_Daily::NS . '/round');
$token = $preview ? wp_create_nonce('tk_preview_round') : TK_Daily::token();
$load_chart = class_exists('DI_Daily_Scores') && method_exists('DI_Daily_Scores', 'enqueue_chart');
if ($load_chart) {
    DI_Daily_Scores::enqueue_chart();
}
remove_action('wp_footer', 'the_block_template_skip_link');
?><!doctype html>
<html lang="sr-Latn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html($preview ? TK_TITLE . ' | Pregled' : TK_TITLE); ?></title>
    <meta name="description" content="<?php echo esc_attr(TK_DESCRIPTION); ?>">
    <?php if ($preview) : ?><meta name="robots" content="noindex, nofollow"><?php else : ?>
        <link rel="canonical" href="<?php echo esc_url($permalink); ?>">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Dnevne igre">
        <meta property="og:locale" content="sr_RS">
        <meta property="og:title" content="<?php echo esc_attr(TK_TITLE); ?>">
        <meta property="og:description" content="<?php echo esc_attr(TK_DESCRIPTION); ?>">
        <meta property="og:url" content="<?php echo esc_url($permalink); ?>">
        <meta property="og:image" content="<?php echo esc_url($image); ?>">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Trag krune, znak krunisanog dvoglavog orla na svetloj pozadini.">
        <meta name="twitter:card" content="summary_large_image">
    <?php endif; ?>
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo esc_url(add_query_arg('ver', TK_VERSION, tk_asset('favicon.png'))); ?>">
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(add_query_arg('ver', TK_VERSION, tk_asset('favicon.svg'))); ?>">
    <link rel="apple-touch-icon" href="<?php echo esc_url(add_query_arg('ver', TK_VERSION, tk_asset('favicon.png'))); ?>">
    <script>
        try {
            const theme = localStorage.getItem('dnevne-igrice-tema');
            if (theme === 'light' || theme === 'dark') document.documentElement.dataset.tkTheme = theme;
        } catch (error) {}
    </script>
    <link rel="stylesheet" href="<?php echo esc_url($css); ?>">
    <?php if(class_exists('DI_Accounts')){ DI_Accounts::assets();DI_Google_Identity::assets();wp_print_styles(array('di-players','di-google-identity','di-navigation')); } ?>
    <?php if($load_chart)wp_print_styles('di-daily-scores'); ?>
</head>
<body class="tk-page">
<a class="tk-skip" href="#tk-main" data-tk-text="Pređi na igru">Pređi na igru</a>
<div class="tk-eagle-outline" aria-hidden="true"></div>
<div class="tk-frame" data-tk-game data-nonce="<?php echo esc_attr(is_user_logged_in()?wp_create_nonce('wp_rest'):''); ?>" data-preview="<?php echo $preview ? 'true' : 'false'; ?>" data-url="<?php echo esc_url($permalink); ?>" data-endpoint="<?php echo esc_url($endpoint); ?>" data-token="<?php echo esc_attr($token); ?>">
    <header class="tk-header"<?php if(class_exists('DI_Accounts')) echo ' data-di-header'; ?>>
        <div class="tk-wordmark">
            <span class="tk-mark" aria-hidden="true"></span>
            <h1 data-tk-text="Trag krune">Trag krune</h1>
        </div>
        <?php if(class_exists('DI_Accounts')) DI_Accounts::menu_toggle('di-tk-menu'); ?>
        <div id="di-tk-menu" class="di-menu-panel">
        <div class="tk-nav di-header-actions" aria-label="Podešavanja igre" data-tk-label="Podešavanja igre">
            <div class="tk-script" role="group" aria-label="Pismo" data-tk-label="Pismo" hidden>
                <button type="button" data-script="Latn" aria-label="Latinica" data-tk-label="Latinica" aria-pressed="true">Lat</button>
                <button type="button" data-script="Cyrl" aria-label="Ćirilica" data-tk-label="Ćirilica" aria-pressed="false">Ћир</button>
            </div>
            <?php if (!$preview) do_action('dnevne_igre_account_navigation'); ?>
            <button type="button" class="tk-theme" aria-label="Tamna tema" aria-pressed="false" hidden>
                <svg class="tk-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4m0-14.2-1.4 1.4M6.3 17.7l-1.4 1.4"/></svg>
                <svg class="tk-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round" aria-hidden="true"><path d="M20.7 14.1A8.75 8.75 0 0 1 9.9 3.3 8.75 8.75 0 1 0 20.7 14.1Z"/></svg>
            </button>
        </div></div>
    </header>

    <main id="tk-main" class="tk-main" tabindex="-1">
        <div class="tk-description">
            <p class="tk-lead" data-tk-text="Dnevni kviz o srpskim vladarima.">Dnevni kviz o srpskim vladarima.</p>
            <p data-tk-text="Prepoznaj vladara sa istorijskog portreta, pa kroz četiri pitanja otkrij više o njegovoj vladavini, porodici i zadužbinama.">Prepoznaj vladara sa istorijskog portreta, pa kroz četiri pitanja otkrij više o njegovoj vladavini, porodici i zadužbinama.</p>
        </div>

        <section class="tk-card" aria-labelledby="tk-panel-title">
            <header class="tk-card-header">
                <div>
                    <span class="tk-label" data-tk-text="Napredak">Napredak</span>
                    <span class="tk-counter">0 / 5</span>
                </div>
                <div class="tk-segments" role="progressbar" aria-label="Odgovorena pitanja" data-tk-label="Odgovorena pitanja" aria-valuemin="0" aria-valuemax="5" aria-valuenow="0">
                    <?php for ($i = 0; $i < 5; $i++) : ?><span aria-hidden="true"></span><?php endfor; ?>
                </div>
                <div class="tk-score">
                    <span class="tk-label" data-tk-text="Poeni">Poeni</span>
                    <span class="tk-score-visible" aria-hidden="true">0</span><span class="tk-score-cap" aria-hidden="true"> / 100</span>
                    <span class="tk-visually-hidden tk-score-reader">0 / 100</span>
                </div>
            </header>

            <div class="tk-panel tk-panel-mode-loading">
                <span class="tk-spinner" aria-hidden="true"></span>
                <h2 id="tk-panel-title" role="status" data-tk-text="Učitavamo današnji izazov…">Učitavamo današnji izazov…</h2>
                <button type="button" class="tk-secondary" data-action="retry" data-tk-text="Pokušaj ponovo" hidden>Pokušaj ponovo</button>
                <noscript>Za igranje je potreban JavaScript.</noscript>
            </div>
            <p class="tk-error" role="alert" hidden></p>
        </section>

    </main>

    <footer class="tk-footer">
        <a href="<?php echo esc_url($preview ? tk_preview_url() : $permalink); ?>" class="tk-footer-brand">
            <span class="tk-mark" aria-hidden="true"></span><span data-tk-text="Trag krune">Trag krune</span>
        </a>
        <div>
            <a href="<?php echo esc_url($contact_url); ?>" data-tk-text="Kontakt">Kontakt</a>
            <button type="button" class="tk-quiet" data-dialog="tk-privacy" data-tk-text="Politika privatnosti" hidden>Politika privatnosti</button>
        </div>
        <a class="tk-footer-author" href="https://cvjetan.dev/" aria-label="Đorđe Cvjetan, cvjetan.dev">
            <img src="<?php echo esc_url(tk_asset('cvjetan-icon.png')); ?>" width="24" height="24" alt="">
            <span>cvjetan.dev</span>
        </a>
    </footer>
</div>

<dialog id="tk-privacy" class="tk-dialog" aria-labelledby="tk-privacy-title">
    <h2 id="tk-privacy-title" data-tk-text="Politika privatnosti">Politika privatnosti</h2>
    <p data-tk-text="Izbor teme i pisma čuva se u pregledaču. Kolačić omogućava jednu gostujuću partiju dnevno. Nalog čuva zvanični pokušaj i omogućava nastavak na drugom uređaju. Server čuva datum i napredak do 30 dana.">Izbor teme i pisma čuva se u pregledaču. Kolačić omogućava jednu gostujuću partiju dnevno. Nalog čuva zvanični pokušaj i omogućava nastavak na drugom uređaju. Server čuva datum i napredak do 30 dana.</p>
    <p data-tk-text="Dnevne igre beleže početke i završetke javnih partija radi zbirne statistike.">Dnevne igre beleže početke i završetke javnih partija radi zbirne statistike.</p>
    <?php if ($preview) : ?><p data-tk-text="Ovaj pregled čuva partiju pod administratorskim nalogom. Partije iz pregleda izuzete su iz zbirne statistike.">Ovaj pregled čuva partiju pod administratorskim nalogom. Partije iz pregleda izuzete su iz zbirne statistike.</p><?php endif; ?>
    <?php if ($privacy_url) : ?><p><a href="<?php echo esc_url($privacy_url); ?>" data-tk-text="Politika privatnosti sajta Dnevne igre">Politika privatnosti sajta Dnevne igre</a></p><?php endif; ?>
    <form method="dialog"><button class="tk-primary" data-tk-text="Zatvori">Zatvori</button></form>
</dialog>
<?php wp_footer(); ?>
<script defer src="<?php echo esc_url($js); ?>"></script>
</body>
</html>
