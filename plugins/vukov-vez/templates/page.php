<?php
defined('ABSPATH') || exit;
remove_action('wp_head', 'wp_site_icon', 99);
?><!doctype html>
<html lang="sr-Latn">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" sizes="192x192" href="<?php echo esc_url(vv_asset('favicon.png')); ?>">
<link rel="apple-touch-icon" href="<?php echo esc_url(vv_asset('favicon.png')); ?>">
<script>try{const t=localStorage.getItem('dnevne-igrice-tema');if(t==='dark'||t==='light')document.documentElement.dataset.vvTheme=t;}catch(e){}</script>
<?php wp_head(); ?>
</head>
<body <?php body_class('vv-page'); ?>>
<?php wp_body_open(); ?>
<?php echo do_shortcode('[vukov_vez]'); ?>
<?php wp_footer(); ?>
</body>
</html>
