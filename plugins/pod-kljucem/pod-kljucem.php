<?php
/**
 * Plugin Name: Pod ključem
 * Description: Dnevna 3D mehanička zagonetka. Svakog dana nova tajna.
 * Version: 0.7.1
 * Requires at least: 6.4
 * Requires PHP: 8.0
 * Author: Đorđe Cvjetan
 * Text Domain: pod-kljucem
 */
defined('ABSPATH') || exit;
const PK_VERSION='0.7.1';
const PK_SLUG='pod-kljucem';
foreach(array('engine','content','store','api','admin','privacy','seo') as $module)require_once __DIR__.'/includes/'.$module.'.php';
function pk_asset(string $file): string {return plugins_url('assets/'.$file,__FILE__);}
function pk_page(): int {$id=(int)get_option('pk_page_id');return $id&&get_post_meta($id,'_pk_game',true)?$id:0;}
function pk_is_page(): bool {return pk_page()&&is_page(pk_page());}
function pk_ready(): bool {return (int)get_option('pk_schema')===1&&defined('DNEVNE_IGRICE_VERSION')&&version_compare(DNEVNE_IGRICE_VERSION,'3.1.4','>=');}
function pk_active(): bool {return pk_ready()&&class_exists('DI_Game_Hub')&&DI_Game_Hub::status(PK_SLUG)==='active';}
function pk_allowed(): bool {return pk_ready()&&(pk_active()||(class_exists('DI_Game_Hub')&&DI_Game_Hub::status(PK_SLUG)==='test'&&current_user_can('manage_options')));}
function pk_preview(): bool {return pk_is_page()&&isset($_GET['pk_preview'])&&current_user_can('manage_options');}
function pk_install(): void {
    if(!pk_page()){$old=get_page_by_path(PK_SLUG,OBJECT,'page');if($old&&!get_post_meta($old->ID,'_pk_game',true))wp_die('Putanja /pod-kljucem/ već je zauzeta. Postojeća stranica je sačuvana.');
        $id=$old?$old->ID:wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_name'=>PK_SLUG,'post_title'=>'Pod ključem','post_content'=>'Istraži misteriozni 3D predmet, otkrij skrivene mehanizme i otključaj novu tajnu svakog dana.','comment_status'=>'closed','meta_input'=>array('_pk_game'=>1)),true);
        if(is_wp_error($id)||!$id)wp_die('Stranica nije kreirana.');update_option('pk_page_id',(int)$id,false);
    }
    if(get_post_meta(pk_page(),'_pk_deactivated',true)&&get_post_status(pk_page())==='draft'){wp_update_post(array('ID'=>pk_page(),'post_status'=>'publish'));delete_post_meta(pk_page(),'_pk_deactivated');}
    add_option('dnevne_igrice_native_game_status_'.PK_SLUG,'inactive','',false);PK_Store::install();PK_Content::upgrade();flush_rewrite_rules(false);
}
register_activation_hook(__FILE__,'pk_install');
register_deactivation_hook(__FILE__,static function(){wp_clear_scheduled_hook('pk_maintenance');if(pk_page()&&get_post_status(pk_page())==='publish'){update_post_meta(pk_page(),'_pk_deactivated',1);wp_update_post(array('ID'=>pk_page(),'post_status'=>'draft'));}});
add_action('admin_init',static function(){if(current_user_can('manage_options')){PK_Store::install();PK_Content::upgrade();}});
add_filter('dnevne_igre_native_games', static function ($games) {
    $id = pk_page();
    if ($id && get_post_status($id) === 'publish') {
        $games[PK_SLUG] = array(
            'name'=>'Pod ključem', 'description'=>'Istraži misteriozni 3D predmet i otključaj novu mehaničku zagonetku svakog dana.',
            'url'=>get_permalink($id), 'page_id'=>$id, 'category'=>'logika', 'rest_namespace'=>PK_Store::NS,
            'admin_pages'=>array('pod-kljucem'=>'Kutije, raspored i 3D pregled'),
        );
    }
    return $games;
});
add_filter('dnevne_igre_native_page',static function($managed){return $managed||pk_is_page();});
add_action('template_redirect',static function(){if(!pk_is_page())return;if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);nocache_headers();
    if(!pk_allowed()&&!pk_preview()){$GLOBALS['wp_query']->set_404();status_header(404);header('X-Robots-Tag: noindex, nofollow');return;}
    if(pk_preview()){ $GLOBALS['wp_query']->is_404=false;status_header(200); }
    if(!pk_active()||pk_preview())header('X-Robots-Tag: noindex, nofollow');PK_Store::guest(true);
},-2);
add_filter('template_include',static function($template){return pk_is_page()&&(pk_allowed()||pk_preview())?__DIR__.'/templates/game.php':$template;},125);
add_filter('di_player_native_row',static function($row,$game,$actor,$day){return $game===PK_SLUG?PK_Store::native($actor,$day):$row;},10,4);
add_action('dnevne_igre_sync_players',array('PK_Store','account_sync'));
add_action('wp_logout',static function(){if(!headers_sent())setcookie('pk_player','',array('expires'=>time()-3600,'path'=>'/','secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));unset($_COOKIE['pk_player']);});

add_filter('dnevne_igre_test_access',static function($allowed,$slug,$request){
    if($slug!==PK_SLUG)return $allowed;
    return $allowed||($request instanceof WP_REST_Request?$request->get_header('X-PK-Preview')==='1':pk_preview());
},10,3);
