<?php
defined('ABSPATH') || exit;
$now = VV_Store::date();
$config = array(
    'daily' => rest_url(VV_Game::NS . '/daily'), 'match' => rest_url(VV_Game::NS . '/match'),
    'labels' => $labels, 'url' => vv_url(),
    'nonce' => is_user_logged_in() ? wp_create_nonce('wp_rest') : '',
    'three' => vv_asset('threads-3d.mjs') . '?ver=' . VV_VERSION, 'animation' => (bool) get_option('vv_3d', true),
);
$brand = '<a class="vv-home vv-brand" href="' . esc_url(vv_url()) . '"><img src="' .
    esc_url(vv_asset('favicon.png')) . '" alt="" width="32" height="32"> Vukov vez</a>';
$privacy_url = get_privacy_policy_url() ?: home_url('/politika-privatnosti/');
?>
<div class="vv-app" id="vv-app" lang="sr-Latn">
    <div class="vv-loader" data-vv="loader" role="status" hidden>
        <div class="vv-loader-art" aria-hidden="true">
            <svg viewBox="0 24 340 228" width="240" height="161" focusable="false">
                <defs>
                    <pattern id="vv-loader-weft" width="12" height="9" patternUnits="userSpaceOnUse">
                        <path d="M0 4.5h12" fill="none" stroke="currentColor" stroke-width="2"/>
                    </pattern>
                </defs>
                <rect x="21" y="30" width="298" height="216" rx="3" class="vv-loader-loom"/>
                <rect x="21" y="30" width="298" height="216" rx="3" class="vv-loader-weft" fill="url(#vv-loader-weft)"/>
            </svg>
            <svg class="vv-loader-fabric" viewBox="0 24 340 228" width="240" height="161" focusable="false">
                <use href="#vv-kilim"/>
            </svg>
        </div>
        <p><?php $t('loading'); ?></p>
    </div>
    <header class="vv-wrap vv-header"<?php if(class_exists('DI_Accounts')) echo ' data-di-header'; ?>>
        <?php echo $brand; ?>
        <?php if(class_exists('DI_Accounts')) DI_Accounts::menu_toggle('di-vv-menu'); ?>
        <div id="di-vv-menu" class="di-menu-panel"><div class="vv-tools di-header-actions">
            <?php do_action('dnevne_igre_account_navigation'); ?>
            <button class="vv-icon vv-theme" type="button" data-vv="theme" hidden aria-label="<?php echo esc_attr($labels['dark']); ?>">
                <svg viewBox="0 0 24 24" width="23" height="23" aria-hidden="true"><path class="vv-moon" d="M20.5 15A8.8 8.8 0 0 1 9 3.5 8.8 8.8 0 1 0 20.5 15Z"/><g class="vv-sun" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="4"/><path d="M12 1.5v3m0 15v3M1.5 12h3m15 0h3M4.6 4.6l2.2 2.2m10.4 10.4 2.2 2.2m-14.8 0 2.2-2.2M17.2 6.8l2.2-2.2"/></g></svg>
            </button>
        </div></div>
    </header>
    <main class="vv-wrap vv-main">
        <section class="vv-hero" aria-labelledby="vv-title">
            <div class="vv-hero-copy">
                <h1 id="vv-title">Vukov vez</h1>
                <p class="vv-subtitle"><?php $t('subtitle'); ?></p>
                <p class="vv-intro"><?php $t('intro'); ?></p>
                <a class="vv-button" href="#vv-game" data-vv="start"><?php $t('cta'); ?>
                    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 5 10 10m-7 0h7V8"/></svg>
                </a>
            </div>
            <div class="vv-ornament" aria-hidden="true">
                <svg viewBox="0 0 340 280" width="340" height="280" focusable="false">
                    <defs>
                        <g id="vv-flower">
                            <path class="vv-ornament-paper" d="M0-52 10-42v10h13v13h13v9h12L58 0 48 10H36v9H23v13H10v10L0 52-10 42V32h-13V19h-13V10h-12L-58 0l10-10h12v-9h13v-13h13v-10Z"/>
                            <path class="vv-ornament-ink" d="M0-36 9-24h11v12l14 12-14 12v12H9L0 36l-9-12h-11V12L-34 0l14-12v-12h11Z"/>
                            <path class="vv-ornament-gold" d="M0-21 21 0 0 21-21 0Z"/>
                            <path class="vv-ornament-green" d="M0-10 10 0 0 10-10 0Z"/>
                            <path class="vv-ornament-paper" d="M0-4 4 0 0 4-4 0Z"/>
                        </g>
                        <g id="vv-branch">
                            <path class="vv-ornament-gold" d="M-3 28V-2l-8-7h-7v-7h10v5l5 5v-13l-9-7v-8h7v6l5 4 5-4v-6h7v8l-9 7v13l5-5v-5h10v7h-7L3-2v30Z"/>
                            <path class="vv-ornament-green" d="M-15 22h8v7h-8l-7 7v-8ZM15 22H7v7h8l7 7v-8Z"/>
                            <path class="vv-ornament-paper" d="m0-36 6 6-6 6-6-6Z"/>
                        </g>
                        <g id="vv-stepped-diamond">
                            <path class="vv-ornament-gold" d="M0-12 5-7h3v3h3l4 4-4 4H8v3H5L0 12l-5-5h-3V4h-3l-4-4 4-4h3v-3h3Z"/>
                            <path class="vv-ornament-ink" d="m0-5 7 5-7 5-7-5Z"/>
                        </g>
                        <pattern id="vv-rug-tiles" width="31" height="20" patternUnits="userSpaceOnUse">
                            <use href="#vv-stepped-diamond" x="15.5" y="10" transform="translate(4.65 3) scale(.70)"/>
                        </pattern>
                    </defs>
                    <g id="vv-kilim">
                    <path class="vv-rug-tassels" d="M22 39H6m16 10H4m18 10H7m15 10H5m17 10H7m15 10H4m18 10H7m15 10H4m18 10H6m16 10H3m19 10H7m15 10H4m18 10H6m16 10H5m17 10H6m16 10H3m19 10H7m15 10H4m18 10H7m15 10H5m17 10H7M318 39h16m-16 10h18m-18 10h15m-15 10h17m-17 10h15m-15 10h18m-18 10h15m-15 10h18m-18 10h16m-16 10h19m-19 10h15m-15 10h18m-18 10h16m-16 10h17m-17 10h16m-16 10h19m-19 10h15m-15 10h18m-18 10h15m-15 10h17m-17 10h15"/>
                    <rect x="21" y="30" width="298" height="216" rx="3" class="vv-rug-ground"/>
                    <rect x="29" y="38" width="282" height="200" rx="2" class="vv-ornament-frame"/>
                    <path d="M40 45H300V64H40ZM40 212H300V231H40Z" fill="url(#vv-rug-tiles)"/>
                    <rect x="39" y="69" width="262" height="138" class="vv-rug-field"/>
                    <path class="vv-rug-stepped" d="M43 76h17v6h13v6h13v6h13v6h13m-69 101h17v-6h13v-6h13v-6h13v-6h13m185-101h-17v6h-13v6h-13v6h-13v6h-13m69 101h-17v-6h-13v-6h-13v-6h-13v-6h-13"/>
                    <use href="#vv-branch" x="84" y="138"/>
                    <use href="#vv-branch" x="256" y="138"/>
                    <use href="#vv-flower" x="170" y="138"/>
                    <use href="#vv-stepped-diamond" x="131" y="90"/><use href="#vv-stepped-diamond" x="209" y="90"/>
                    <use href="#vv-stepped-diamond" x="131" y="186"/><use href="#vv-stepped-diamond" x="209" y="186"/>
                    </g>
                    <path class="vv-ornament-frame vv-warp" d="M124 86v105m23-109v112m23-112v112m23-112v112m23-108v105"/>
                    <path class="vv-ornament-frame vv-weft" d="M116 93h108m-119 22h130m-136 23h142m-136 23h130m-119 22h108"/>
                </svg>
            </div>
        </section>
        <section class="vv-game" id="vv-game" tabindex="-1" aria-labelledby="vv-game-title">
            <header class="vv-game-header">
                <div>
                    <time class="vv-date" data-vv="date" datetime="<?php echo esc_attr($now->format('Y-m-d')); ?>"><?php echo esc_html($now->format('d.m.Y.')); ?></time>
                    <h2 id="vv-game-title"><?php $t('day'); ?></h2>
                </div>
                <button type="button" class="vv-icon" data-vv="help" aria-controls="vv-help" aria-haspopup="dialog" aria-label="<?php echo esc_attr($labels['help']); ?>" hidden>?</button>
            </header>
            <div class="vv-stats" data-vv="summary" hidden>
                <span><?php $t('solved'); ?> <b data-vv="solved">0/10</b></span>
                <span><?php $t('score'); ?> <b data-vv="score">0/100</b></span>
                <span><?php $t('errors'); ?> <b data-vv="mistakes">0</b></span>
            </div>
            <div class="vv-progress" data-vv="progress" aria-hidden="true" hidden><?php for ($segment = 0; $segment < 10; ++$segment) : ?><i></i><?php endfor; ?></div>
            <div class="vv-feedback"><p class="vv-status" data-vv="status" role="status"></p></div>
            <button type="button" class="vv-button" data-vv="retry" hidden><?php $t('retry'); ?></button>
            <noscript><p><?php $t('js'); ?></p></noscript>
            <div class="vv-board" data-vv="board" hidden>
                <h3 class="vv-column-title" id="vv-word-heading"><?php $t('left'); ?></h3>
                <h3 class="vv-column-title" id="vv-definition-heading"><?php $t('right'); ?></h3>
                <div class="vv-pairs" data-vv="pairs"></div>
                <svg class="vv-threads" data-vv="threads" aria-hidden="true" focusable="false"></svg>
            </div>
            <section data-vv="results" class="vv-results" hidden aria-labelledby="vv-result-title">
                <h3 id="vv-result-title" tabindex="-1"><?php $t('finished'); ?></h3>
                <p data-vv="final"></p>
                <div class="vv-result-actions">
                    <button class="vv-button" type="button" data-vv="share"><?php $t('share'); ?></button>
                    <a href="<?php echo esc_url(home_url('/#katalog')); ?>"><?php $t('other'); ?></a>
                </div>
                <p role="status" data-vv="shared"></p>
                <p><?php $t('countdown'); ?> <strong data-vv="countdown"></strong></p>
                <h4><?php $t('dictionary'); ?></h4>
                <dl class="vv-dictionary" data-vv="dictionary"></dl>
            </section>
        </section>
        <div class="vv-information">
            <section class="vv-panel" aria-labelledby="vv-rules-title">
                <h2 id="vv-rules-title"><?php $t('help'); ?></h2>
                <ol class="vv-rules">
                    <?php foreach (array('rule1', 'rule2', 'rule3') as $rule) : ?><li><?php $t($rule); ?></li><?php endforeach; ?>
                </ol>
            </section>
            <section class="vv-panel" aria-labelledby="vv-heritage">
                <h2 id="vv-heritage"><?php $t('why'); ?></h2>
                <p><?php $t('heritage'); ?></p>
                <a class="vv-heritage-source" href="https://nkns.etnografskimuzej.rs/cyr/popis-nkns/pirotsko-tshilimarstvo">Pirotsko ćilimarstvo</a>
            </section>
        </div>
    </main>
    <footer class="vv-wrap vv-footer">
        <?php echo $brand; ?>
        <a data-vv="privacy" href="<?php echo esc_url($privacy_url); ?>" aria-haspopup="dialog" aria-controls="vv-privacy"><?php $t('privacy'); ?></a>
        <a class="vv-author" href="https://cvjetan.dev/"><img src="<?php echo esc_url(vv_asset('cvjetan.png')); ?>" alt="" width="27" height="27"> cvjetan.dev</a>
    </footer>
    <dialog class="vv-dialog" id="vv-help" data-vv="help-dialog" aria-labelledby="vv-help-title">
        <div class="vv-dialog-body">
            <div class="vv-dialog-heading"><h2 id="vv-help-title"><?php $t('help_title'); ?></h2><form method="dialog"><button class="vv-icon" aria-label="<?php echo esc_attr($labels['close']); ?>" autofocus>×</button></form></div>
            <div class="vv-help-image" aria-hidden="true"><span>Aa</span><svg viewBox="0 0 120 30" width="120" height="30"><path d="M1 9C46 25 75 25 119 9"/></svg><span>✓</span></div>
            <ol class="vv-rules"><?php foreach (array('rule1', 'rule2', 'rule3') as $rule) : ?><li><?php $t($rule); ?></li><?php endforeach; ?></ol>
        </div>
    </dialog>
    <dialog class="vv-dialog" id="vv-privacy" data-vv="privacy-dialog" aria-labelledby="vv-privacy-title">
        <div class="vv-dialog-body">
            <div class="vv-dialog-heading"><h2 id="vv-privacy-title"><?php $t('privacy'); ?></h2><form method="dialog"><button class="vv-icon" aria-label="<?php echo esc_attr($labels['close']); ?>" autofocus>×</button></form></div>
            <p><?php $t('privacy_text'); ?></p>
            <a href="<?php echo esc_url($privacy_url); ?>"><?php $t('portal'); ?></a>
        </div>
    </dialog>
    <script type="application/json" id="vv-config"><?php echo wp_json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE); ?></script>
</div>
