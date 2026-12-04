<?php
defined('ABSPATH') || exit;
function pk_seo_title(): string {return 'Pod ključem – Dnevne 3D zagonetke';}
function pk_seo_description(): string {return 'Otključaj misterioznu 3D kutiju, otkrij skrivene mehanizme i reši novu logičku zagonetku svakog dana. Igraj besplatno na Dnevnim igrama.';}
foreach(array('pre_get_document_title','wpseo_title','slim_seo_meta_title','wpseo_opengraph_title','slim_seo_open_graph_title') as $hook)add_filter($hook,static function($v){return pk_is_page()?pk_seo_title():$v;},99);
foreach(array('wpseo_metadesc','slim_seo_meta_description','wpseo_opengraph_desc','slim_seo_open_graph_description') as $hook)add_filter($hook,static function($v){return pk_is_page()?pk_seo_description():$v;},99);
foreach(array('wpseo_twitter_image','slim_seo_open_graph_image','slim_seo_twitter_card_image') as $hook)add_filter($hook,static function($v){return pk_is_page()?pk_asset('share.png'):$v;},99);
add_action('wpseo_add_opengraph_images',static function($images){if(pk_is_page())$images->add_image(pk_asset('share.png'));},99);
add_filter('wp_robots',static function($r){if(pk_is_page()&&(!pk_active()||pk_preview())){$r['noindex']=true;$r['nofollow']=true;unset($r['index']);}return $r;});
add_action('wp_head',static function(){if(!pk_is_page())return;
    if(!defined('WPSEO_VERSION')&&!class_exists('SlimSEO\\Plugin')){echo '<meta name="description" content="'.esc_attr(pk_seo_description()).'"><meta property="og:title" content="'.esc_attr(pk_seo_title()).'"><meta property="og:description" content="'.esc_attr(pk_seo_description()).'"><meta property="og:type" content="website"><meta property="og:url" content="'.esc_url(get_permalink(pk_page())).'"><meta property="og:image" content="'.esc_url(pk_asset('share.png')).'"><meta name="twitter:card" content="summary_large_image">';}
    echo '<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><script type="application/ld+json">'.wp_json_encode(array('@context'=>'https://schema.org','@type'=>'VideoGame','@id'=>get_permalink(pk_page()).'#game','name'=>'Pod ključem','description'=>pk_seo_description(),'url'=>get_permalink(pk_page()),'image'=>pk_asset('share.png'),'gamePlatform'=>'Web browser','genre'=>'Puzzle','inLanguage'=>array('sr-Latn','sr-Cyrl','en'),'isAccessibleForFree'=>true),JSON_HEX_TAG|JSON_HEX_AMP).'</script>';
},25);
add_action('wp_enqueue_scripts',static function(){if(pk_is_page()&&(pk_allowed()||pk_preview())){wp_enqueue_style('pk-game',pk_asset('workshop.css'),array(),PK_VERSION);if(class_exists('DI_Daily_Scores'))DI_Daily_Scores::enqueue_chart();}});
// Keep WordPress/SEO/account hooks but do not load unrelated theme/page-builder assets.
add_action('wp_enqueue_scripts',static function(){if(!pk_is_page())return;foreach(array(wp_styles(),wp_scripts()) as $registry)foreach($registry->queue as $handle){$src=$registry->registered[$handle]->src??'';if(preg_match('~/(?:themes|plugins/(?:elementor|astra-addon|header-footer-elementor|ultimate-elementor))/~',(string)$src)||in_array($handle,array('global-styles','classic-theme-styles','wp-block-library'),true))$registry->dequeue($handle);}},PHP_INT_MAX);
