<?php
defined('ABSPATH') || exit;
$view = SND_Site::view();
$icon = in_array($view, SND_Kinds::ALL, true) ? $view : 'home';
remove_action('wp_head', 'wp_site_icon', 99);
?><!doctype html>
<html lang="<?php echo esc_attr(SND_I18n::html_lang()); ?>" dir="ltr" data-snd-theme="<?php echo SND_I18n::theme()==='dark'?'dark':'light'; ?>" data-snd-preference="<?php echo esc_attr(SND_I18n::theme()); ?>">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo esc_html(wp_get_document_title()); ?></title>
<link rel="icon" type="image/png" sizes="192x192" href="<?php echo esc_url(SND_URL . 'assets/icons/' . $icon . '.png'); ?>">
<link rel="apple-touch-icon" href="<?php echo esc_url(SND_URL . 'assets/icons/' . $icon . '.png'); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class('snd-app-body'); ?>>
<?php wp_body_open(); ?>
<div class="snd-app">
<?php if(SND_Settings::get('river_background') && SND_Site::view()!=='river'): ?><div class="snd-river-background" aria-hidden="true"></div><?php endif; ?>
<div id="snd-page-loader" class="snd-page-loader" role="status" hidden><?php echo SND_Site::loader(); ?><span class="snd-app-sr-only"><?php echo esc_html(SND_I18n::t('Učitavanje…')); ?></span></div>
<?php ob_start();SND_Site::header();echo SND_I18n::html(ob_get_clean()); ?>
<main id="snd-content" class="snd-app-content snd-view-<?php echo esc_attr(SND_Site::view()); ?>">
<?php ob_start();SND_Site::content();echo SND_I18n::html(ob_get_clean()); ?>
</main>
<footer class="snd-app-footer">
    <a class="snd-footer-brand" href="<?php echo esc_url(SND_Site::url()); ?>">
        <?php echo SND_Site::compass(); ?><span><?php echo esc_html(SND_Settings::get('app_name')); ?></span>
    </a>
    <nav class="snd-footer-links" aria-label="<?php echo esc_attr(SND_I18n::t('Podnožje')); ?>">
        <a href="https://dnevneigre.rs/#kontakt"><?php echo esc_html(SND_I18n::t('Kontakt')); ?></a>
        <a href="<?php echo esc_url(SND_Site::url('privacy')); ?>"><?php echo esc_html(SND_I18n::t('Politika privatnosti')); ?></a>
    </nav>
    <a class="snd-footer-author" href="https://cvjetan.dev/" aria-label="Đorđe Cvjetan, cvjetan.dev">
        <span class="snd-footer-author-mark" aria-hidden="true"></span><span>cvjetan.dev</span>
    </a>
</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
