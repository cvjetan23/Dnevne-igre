<?php
defined('ABSPATH') || exit;

final class DI_Accounts {
    const VERSION = 2;
    public static function url($view = 'day') {
        $ids = (array) get_option('di_account_pages', array());
        $slugs = array('day'=>'moj-nalog','login'=>'prijava','ranking'=>'rang-lista');
        return isset($ids[$view]) && get_post_status($ids[$view]) === 'publish' ? get_permalink($ids[$view]) : home_url('/'.$slugs[$view].'/');
    }
    public static function view() {
        $id = get_queried_object_id();
        foreach ((array) get_option('di_account_pages', array()) as $view=>$page) { if ($id && (int)$page === $id && is_page()) return $view; }
        return '';
    }
    public static function surface() { return !is_admin() && !dnevne_igrice_is_legacy_site() && !is_feed() && !is_embed(); }
    public static function registration_enabled() {
        $own = get_option('di_account_settings', array());
        if (isset($own['registration_enabled'])) return (bool)$own['registration_enabled'];
        $old = (array)get_option('snd_settings', array());
        return !isset($old['registration_enabled']) || !empty($old['registration_enabled']);
    }
    public static function install() {
        if (dnevne_igrice_is_legacy_site()) return;
        DI_Players::install();
        self::update_privacy_policy();
        if(class_exists('SND_Ranking')&&SND_Ranking::ready()&&!get_option('di_snd_history_migration_started')){update_option('di_snd_history_migration_started',true,false);wp_schedule_single_event(time()+10,'di_player_history_migrate');}
        if ((int)get_option('di_account_pages_version') === self::VERSION) return;
        $ids=(array)get_option('di_account_pages', array());
        foreach (array('day'=>array('moj-nalog','Moj nalog'),'login'=>array('prijava','Prijava'),'ranking'=>array('rang-lista','Rang-lista')) as $view=>$page) {
            $owned=isset($ids[$view]) ? get_post($ids[$view]) : null;
            if ($owned && get_post_meta($owned->ID,'_di_account_page',true)===$view) {
                $collision=get_page_by_path($page[0],OBJECT,'page');
                $change=array('ID'=>$owned->ID,'post_title'=>$page[1]);
                if (!$collision || $collision->ID===$owned->ID) $change['post_name']=$page[0];
                wp_update_post($change);continue;
            }
            $existing=get_page_by_path($page[0],OBJECT,'page');
            if ($existing && !get_post_meta($existing->ID,'_di_account_page',true)) { $page[0]='dnevne-igre-'.$page[0];$existing=get_page_by_path($page[0],OBJECT,'page');if($existing&&!get_post_meta($existing->ID,'_di_account_page',true))$existing=null; }
            $id=$existing ? $existing->ID : wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_name'=>$page[0],'post_title'=>$page[1],'meta_input'=>array('_di_account_page'=>$view)),true);
            if (!is_wp_error($id) && $id) $ids[$view]=(int)$id;
        }
        update_option('di_account_pages',$ids,false);
        if (count($ids)===3) update_option('di_account_pages_version',self::VERSION,false);
    }
    public static function update_privacy_policy() {
        if (!current_user_can('manage_options') || get_option('di_privacy_version')==='2026-12-03') return;
        $id=(int)get_option('wp_page_for_privacy_policy');
        $page=$id?get_post($id):null;
        if (!$page || $page->post_type!=='page') return;
        ob_start();require __DIR__.'/privacy.php';$content=ob_get_clean();
        // Keep the previous text in WordPress revisions; later admin edits remain editable.
        wp_save_post_revision($id);
        $result=wp_update_post(array('ID'=>$id,'post_content'=>$content),true);
        if (!is_wp_error($result)) update_option('di_privacy_version','2026-12-03',false);
    }
    public static function prepare() {
        if (!self::surface()) return;
        $old_account_path=untrailingslashit(wp_parse_url(home_url('/moj-dan/'),PHP_URL_PATH));
        if (untrailingslashit(wp_parse_url($_SERVER['REQUEST_URI']??'',PHP_URL_PATH))===$old_account_path
            && untrailingslashit(wp_parse_url(self::url(),PHP_URL_PATH))!==$old_account_path) {
            $target=self::url();
            foreach(array('igra','istorija') as $name)if(isset($_GET[$name])&&is_string($_GET[$name]))$target=add_query_arg($name,sanitize_text_field(wp_unslash($_GET[$name])),$target);
            wp_safe_redirect($target,301);exit;
        }
        if (is_user_logged_in() || self::view()) { if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE',true); nocache_headers(); }
        if (in_array(self::view(),array('day','login'),true)) { header('X-Robots-Tag: noindex, nofollow',true); header('Referrer-Policy: no-referrer'); }
        if (self::view()==='login' && isset($_GET['key'],$_GET['login']) && is_string($_GET['key']) && is_string($_GET['login'])) {
            $login=wp_unslash($_GET['login']);$key=wp_unslash($_GET['key']);
            if (!is_wp_error(check_password_reset_key($key,$login))) setcookie('di_password_reset',base64_encode(wp_json_encode(array($login,$key))),array('expires'=>time()+20*MINUTE_IN_SECONDS,'path'=>'/','secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));
            wp_safe_redirect(add_query_arg('mode','reset',self::url('login')));exit;
        }
        // Old links remain useful, including outstanding password reset links.
        if (class_exists('SND_Site') && in_array(SND_Site::view(),array('login','account'),true)) {
            $target=self::url(SND_Site::view()==='account'?'day':'login');
            foreach(array('key','login','mode','notice') as $name)if(isset($_GET[$name])&&is_string($_GET[$name])&&strlen($_GET[$name])<512)$target=add_query_arg($name,wp_unslash($_GET[$name]),$target);
            wp_safe_redirect($target); exit;
        }
    }
    public static function assets() {
        if (!self::surface()) return;
        wp_enqueue_style('di-navigation',plugins_url('../assets/navigation.css',__FILE__),array(),DNEVNE_IGRICE_VERSION);
        wp_enqueue_script('di-navigation',plugins_url('../assets/navigation.js',__FILE__),array(),DNEVNE_IGRICE_VERSION,true);
        wp_enqueue_style('di-players',plugins_url('../assets/players.css',__FILE__),array(),DNEVNE_IGRICE_VERSION);
        wp_enqueue_script('di-players',plugins_url('../assets/players.js',__FILE__),array(),DNEVNE_IGRICE_VERSION,true);
        wp_add_inline_script('di-players','window.diPlayers='.wp_json_encode(array('ajax'=>admin_url('admin-ajax.php'),'account'=>self::url(),'login'=>self::url('login'),'ranking'=>self::url('ranking'),'view'=>self::view(),'day'=>DI_Players::today(),'sndAjax'=>class_exists('SND_Site')?admin_url('admin-ajax.php'):''),JSON_HEX_TAG|JSON_HEX_AMP).';','before');
    }
    public static function menu_toggle($id) {
        echo '<button type="button" class="di-menu-toggle" data-di-menu-toggle aria-controls="'.esc_attr($id).'" aria-expanded="false" aria-label="Otvori meni" hidden><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path class="di-menu-open" d="M4 6h16M4 12h16M4 18h16"/><path class="di-menu-close" d="m6 6 12 12M18 6 6 18"/></svg><span>Meni</span></button>';
    }
    public static function nav() {
        if (!self::surface()) return;
        $slug='';foreach(DI_Players::games() as $key=>$game){if((int)$game['page_id']===get_queried_object_id()){$slug=$key;break;}}
        if($slug)echo '<a class="di-game-ranking-link" href="'.esc_url(add_query_arg('igra',$slug,self::url('ranking'))).'" aria-label="Rang-lista ove igre" title="Rang-lista ove igre"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M7 3h10v6a5 5 0 0 1-10 0ZM7 5H3v3a4 4 0 0 0 4 4m10-7h4v3a4 4 0 0 1-4 4M12 14v6m-5 1h10"/></svg></a>';
        echo '<nav class="di-player-nav" aria-label="Nalog igrača"><a href="'.esc_url(self::url()).'" data-di-account><svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="3.5"/><path d="M4 22v-3a8 8 0 0 1 16 0v3"/></svg><span>'.(is_user_logged_in()?'Moj nalog':'Prijavi se').'</span></a></nav>';
    }
    public static function form() {
        echo '<form data-di-auth-form><div class="di-auth-tabs" role="group" aria-label="Pristup nalogu"><button type="button" data-di-mode="login" aria-pressed="true">Prijava</button><button type="button" data-di-mode="register" aria-pressed="false">Napravi nalog</button></div><p data-di-auth-copy>Jedan nalog za sve naše dnevne igre.</p><label for="di-login">Korisničko ime ili imejl</label><input id="di-login" name="login" autocomplete="username" maxlength="254" required><div data-di-register hidden><label for="di-email">Imejl adresa</label><input id="di-email" name="email" type="email" autocomplete="email" maxlength="254" disabled></div><div data-di-password><label for="di-password">Lozinka</label><input id="di-password" name="password" type="password" autocomplete="current-password" maxlength="512" required><label class="di-check"><input name="remember" type="checkbox" value="1"> Zapamti me</label></div><button class="di-primary" type="submit" data-di-submit>Prijavi se</button><button type="button" class="di-text" data-di-mode="lost">Zaboravljena lozinka?</button><p role="status" aria-live="polite" data-di-auth-status></p></form>';
    }
    public static function footer() {
        if (!self::surface()) return;
        echo '<dialog id="di-auth" class="di-auth" aria-labelledby="di-auth-title"><div class="di-auth-inner"><button class="di-auth-close" type="button" data-di-close aria-label="Zatvori prijavu">×</button><a class="di-auth-brand" href="'.esc_url(home_url('/')).'"><img src="'.esc_url(plugins_url('../assets/favicon.png',__FILE__)).'" alt="" width="35" height="35">Dnevne igre</a><h2 id="di-auth-title">Dobro došao/la</h2>';
        self::form();
        if (!is_user_logged_in() && DI_Google_Identity::enabled()) { echo '<div class="di-google-separator">ili nastavi preko Google-a</div>'; DI_Google_Identity::render(); }
        echo '<p class="di-auth-note">Tvoj profil je privatan. Na rang-listi prikazuje se samo nadimak. Prikaz možeš sakriti u podešavanjima.</p><p class="di-auth-note"><a href="'.esc_url(get_privacy_policy_url() ?: home_url('/politika-privatnosti/')).'">Politika privatnosti</a></p></div></dialog><p class="di-player-toast" role="status" data-di-toast hidden></p>';
    }
    private static function response($data,$status=200) { nocache_headers(); header('Cache-Control: private, no-store, max-age=0'); wp_send_json($data,$status); }
    public static function clear_guest_cookies() {
        foreach(array('tk_player','vv_player','oko_player') as $cookie){if(!headers_sent())setcookie($cookie,'',array('expires'=>time()-3600,'path'=>'/','secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));unset($_COOKIE[$cookie]);}
    }
    public static function session_data() {
        $id=get_current_user_id();
        return array('authenticated'=>(bool)$id,'nonce'=>wp_create_nonce('di_player'),'restNonce'=>$id?wp_create_nonce('wp_rest'):'','user'=>$id?array('id'=>$id,'nickname'=>DI_Players::alias($id)) : null,'favorites'=>$id?DI_Players::favorites($id):array(),'registration'=>self::registration_enabled());
    }
    public static function session() {
        if (($_SERVER['HTTP_SEC_FETCH_SITE']??'')==='cross-site' || (isset($_SERVER['HTTP_ORIGIN']) && $_SERVER['HTTP_ORIGIN']!==DI_Google_Identity::origin())) self::response(array('message'=>'Nalog otvori sa ovog sajta.'),403);
        self::response(self::session_data());
    }
    public static function request() {
        foreach (array('nonce','operation','login','password','email','nickname','favorites') as $field) if (isset($_POST[$field]) && !is_string($_POST[$field])) self::response(array('message'=>'Neispravan zahtev.'),400);
        if ((int)($_SERVER['CONTENT_LENGTH']??0)>16000) self::response(array('message'=>'Zahtev je prevelik.'),413);
        if (($_SERVER['HTTP_ORIGIN']??'')!==DI_Google_Identity::origin() || !wp_verify_nonce($_POST['nonce']??'','di_player')) self::response(array('message'=>'Forma je istekla. Osveži stranicu.'),403);
        $operation=is_string($_POST['operation']??null)?$_POST['operation']:'';
        $sensitive=in_array($operation,array('login','register','lost','reset'),true);
        if (!DI_Account_Rate::allow('di-auth-'.$operation,$sensitive?20:120,($sensitive?15:5)*MINUTE_IN_SECONDS,DI_Account_Rate::actor(),$sensitive?80:360)) self::response(array('message'=>'Previše pokušaja. Sačekaj nekoliko minuta.'),429);
        if ($operation==='login') {
            if (is_user_logged_in()) self::response(array('success'=>true));
            $user=wp_signon(array('user_login'=>sanitize_text_field(wp_unslash($_POST['login']??'')),'user_password'=>wp_unslash($_POST['password']??''),'remember'=>!empty($_POST['remember'])),is_ssl());
            if (is_wp_error($user)) self::response(array('message'=>'Korisničko ime ili lozinka nisu ispravni.'),401);
            wp_set_current_user($user->ID); self::response(array('success'=>true));
        }
        if ($operation==='reset') {
            $raw=$_COOKIE['di_password_reset']??'';$pair=is_string($raw)?json_decode(base64_decode($raw,true)?:'',true):null;
            if (!is_array($pair) || count($pair)!==2 || !is_string($pair[0]) || !is_string($pair[1])) self::response(array('message'=>'Link je istekao. Zatraži novi link za lozinku.'),400);
            $user=check_password_reset_key($pair[1],$pair[0]);
            if (is_wp_error($user)) self::response(array('message'=>'Link je istekao. Zatraži novi link za lozinku.'),400);
            $password=wp_unslash($_POST['password']??'');
            if (strlen($password)<12 || strlen($password)>512) self::response(array('message'=>'Lozinka treba da ima između 12 i 512 znakova.'),400);
            reset_password($user,$password);setcookie('di_password_reset','',array('expires'=>time()-3600,'path'=>'/','secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));
            self::response(array('success'=>true,'message'=>'Nova lozinka je sačuvana. Sada možeš da se prijaviš.'));
        }
        if ($operation==='register' || $operation==='lost') {
            if (is_user_logged_in()) self::response(array('message'=>'Već si prijavljen/a.'),409);
            if ($operation==='register') {
                if (!self::registration_enabled()) self::response(array('message'=>'Registracija trenutno nije omogućena.'),403);
                $email=sanitize_email(wp_unslash($_POST['email']??''));$login=sanitize_user(wp_unslash($_POST['login']??''),true);
                if (!is_email($email) || !$login || strlen($login)>60) self::response(array('message'=>'Unesi važeće korisničko ime i imejl.'),400);
                if (!email_exists($email) && !username_exists($login)) {
                    $id=wp_insert_user(array('user_login'=>$login,'user_email'=>$email,'display_name'=>$login,'user_pass'=>wp_generate_password(48,true,true),'role'=>'subscriber'));
                    if (!is_wp_error($id)) wp_new_user_notification($id,null,'user');
                }
                self::response(array('success'=>true,'message'=>'Ako adresa i korisničko ime mogu da se koriste, stiže ti mejl za postavljanje lozinke. Ako već imaš nalog, izaberi prijavu ili obnovu lozinke.'));
            }
            $address=sanitize_text_field(wp_unslash($_POST['login']??''));
            if (!DI_Account_Rate::allow('di-reset-address',3,15*MINUTE_IN_SECONDS,hash('sha256',strtolower($address)),80)) self::response(array('success'=>true,'message'=>'Ako nalog postoji, poslat je link za promenu lozinke.'));
            retrieve_password(sanitize_text_field(wp_unslash($_POST['login']??'')));
            self::response(array('success'=>true,'message'=>'Ako nalog postoji, poslat je link za promenu lozinke. Proveri i neželjenu poštu.'));
        }
        if (!is_user_logged_in()) self::response(array('message'=>'Prijavi se da sačuvaš podatke.'),401);
        if ($operation==='logout') { wp_logout(); self::response(array('success'=>true)); }
        if ($operation==='sync') { DI_Players::sync(); self::response(array('success'=>true)); }
        if ($operation==='favorites') {
            $favorites=json_decode(wp_unslash($_POST['favorites']??'[]'),true);
            if (!is_array($favorites) || count($favorites)>10) self::response(array('message'=>'Izaberi najviše deset omiljenih igara.'),400);
            $saved=DI_Players::save_favorites(get_current_user_id(),$favorites);
            self::response(array('success'=>true,'favorites'=>$saved));
        }
        if ($operation==='profile') {
            $alias=DI_Players::clean_alias(wp_unslash($_POST['nickname']??''));
            if (!$alias) self::response(array('message'=>'Nadimak mora imati od 2 do 32 znaka i ne sme biti imejl adresa.'),400);
            $profile=array('alias'=>$alias,'hidden'=>!empty($_POST['hidden']));
            update_user_meta(get_current_user_id(),'di_player_profile',$profile);
            update_user_meta(get_current_user_id(),'snd_rank_profile',$profile);
            if (class_exists('SND_Ranking') && SND_Ranking::ready()) {global $wpdb;$wpdb->update(SND_Ranking::table(),array('hidden'=>(int)$profile['hidden']),array('user_id'=>get_current_user_id()));}
            self::response(array('success'=>true));
        }
        self::response(array('message'=>'Nepoznat zahtev.'),400);
    }
    public static function welcome_message($mail,$user,$blogname) {
        if (dnevne_igrice_is_legacy_site()) return $mail;
        preg_match_all('~https?://[^\s<>]+~',$mail['message'],$matches);$key='';
        foreach($matches[0] as $link){parse_str(wp_parse_url(html_entity_decode($link),PHP_URL_QUERY)?:'',$query);if(isset($query['key'])&&is_string($query['key'])){$key=$query['key'];break;}}
        if(!$key)return $mail;
        $url=add_query_arg(array('mode'=>'reset','key'=>$key,'login'=>$user->user_login),self::url('login'));
        $mail['subject']='Dnevne igre | Tvoj nalog je spreman';
        $mail['message']=dnevne_igrice_mail_layout(array('heading'=>'Dobro došao/la u Dnevne igre','preview'=>'Jedan nalog za tvoje omiljene igre i rezultate.','eyebrow'=>'Tvoj nalog','body'=>dnevne_igrice_mail_paragraph('Postavi lozinku i sačuvaj svoj napredak u svim našim igrama.'),'action'=>'Postavi lozinku','url'=>$url,'note'=>'Ako nisi tražio/la ovaj nalog, zanemari ovu poruku.','fallback'=>'Ako dugme ne radi, otvori ovu adresu.'));
        $mail['headers']=array('Content-Type: text/html; charset=UTF-8');return $mail;
    }
}
add_action('admin_init',array('DI_Accounts','install'));
add_action('template_redirect',array('DI_Accounts','prepare'),-5);
add_action('wp_enqueue_scripts',array('DI_Accounts','assets'),7);
add_action('wp_footer',array('DI_Accounts','footer'),8);
add_action('dnevne_igre_account_navigation',array('DI_Accounts','nav'));
foreach (array('wp_ajax_di_player_session','wp_ajax_nopriv_di_player_session') as $hook) add_action($hook,array('DI_Accounts','session'));
foreach (array('wp_ajax_di_player','wp_ajax_nopriv_di_player') as $hook) add_action($hook,array('DI_Accounts','request'));
add_filter('wp_new_user_notification_email',array('DI_Accounts','welcome_message'),20,3);

add_filter('retrieve_password_notification_email',static function($mail,$key,$login){
    if(dnevne_igrice_is_legacy_site())return $mail;
    $url=add_query_arg(array('mode'=>'reset','key'=>$key,'login'=>$login),DI_Accounts::url('login'));
    $mail['subject']='Dnevne igre | Nova lozinka';
    $mail['message']=dnevne_igrice_mail_layout(array('eyebrow'=>'Pristup nalogu','heading'=>'Vrati se svojim igrama','preview'=>'Link za postavljanje nove lozinke.','body'=>dnevne_igrice_mail_paragraph('Zatražena je nova lozinka za tvoj nalog. Izaberi je preko dugmeta ispod.'),'action'=>'Postavi novu lozinku','url'=>$url,'fallback'=>'Ako dugme ne radi, otvori ovu adresu.','note'=>'Ako zahtev nije tvoj, zanemari ovaj mejl. Tvoja lozinka ostaje ista.'));
    $mail['headers']=array('Content-Type: text/html; charset=UTF-8');return $mail;
},30,3);

add_action('wp_logout',array('DI_Accounts','clear_guest_cookies'));

add_filter('show_admin_bar',static function($show){return DI_Accounts::surface()?false:$show;});
add_filter('wp_robots',static function($robots){if(in_array(DI_Accounts::view(),array('login','day'),true)){$robots['noindex']=true;$robots['nofollow']=true;unset($robots['index']);}return $robots;});
