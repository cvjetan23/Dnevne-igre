<?php
defined('ABSPATH') || exit;
final class PK_API {
    public static function permit(WP_REST_Request $r) {
        if(!pk_ready())return new WP_Error('pk_dependency','Potreban je zajednički dodatak Dnevne igre3.1.4i migrirana baza.',array('status'=>503));
        if(!pk_allowed()&&!(current_user_can('manage_options')&&$r->get_header('X-PK-Preview')==='1'))return new WP_Error('pk_unavailable','Igra trenutno nije javno dostupna.',array('status'=>404));
        $origin=wp_parse_url(home_url('/'),PHP_URL_SCHEME).'://'.wp_parse_url(home_url('/'),PHP_URL_HOST);$port=wp_parse_url(home_url('/'),PHP_URL_PORT);if($port)$origin.=':'.$port;
        if(($_SERVER['HTTP_SEC_FETCH_SITE']??'')==='cross-site'||(isset($_SERVER['HTTP_ORIGIN'])&&$_SERVER['HTTP_ORIGIN']!==$origin))return new WP_Error('pk_origin','Igru pokreni sa ovog sajta.',array('status'=>403));
        if($r->get_method()!=='GET'&&(!$r->is_json_content_type()||($_SERVER['HTTP_ORIGIN']??'')!==$origin))return new WP_Error('pk_origin','Potreban je same-origin JSON zahtev.',array('status'=>403));
        if((int)($_SERVER['CONTENT_LENGTH']??0)>12000)return new WP_Error('pk_size','Prevelik zahtev.',array('status'=>413));
        if(is_user_logged_in()&&!wp_verify_nonce($r->get_header('X-WP-Nonce'),'wp_rest'))return new WP_Error('pk_nonce','Osveži stranicu.',array('status'=>403));
        $token=PK_Store::token();if(!$token||!hash_equals($token,(string)$r->get_header('X-PK-Token')))return new WP_Error('pk_session','Osveži stranicu da obnoviš sesiju.',array('status'=>403));
        if(!class_exists('DI_Account_Rate')||!DI_Account_Rate::allow('pk-api',180,MINUTE_IN_SECONDS,PK_Store::actor(),1200))return new WP_Error('pk_rate','Previše zahteva. Sačekaj minut.',array('status'=>429));return true;
    }
    public static function respond($data) {return is_wp_error($data)?$data:new WP_REST_Response($data,200,array('Cache-Control'=>'private, no-store, max-age=0','Vary'=>'Cookie'));}
    public static function bootstrap(WP_REST_Request $request) {
        $p=PK_Content::day(PK_Store::today());$key=$request->get_param('preview');if($key!==null){if(!current_user_can('manage_options')||!is_string($key)||!($p=PK_Content::by_key($key)))return new WP_Error('pk_preview','Nedozvoljen pregled.',array('status'=>403));}$actor=PK_Store::actor();$existing=PK_Store::native($actor,PK_Store::today());if($existing)PK_Store::sync($existing);
        $practice=array();foreach(PK_Content::all(true) as $row){$q=json_decode($row['payload'],true);$practice[]=array('id'=>$q['id'],'title'=>$q['title']);}
        $archive=array();foreach(PK_Content::archives() as $row){$q=json_decode($row['payload'],true);$archive[]=array('day'=>$row['day_key'],'title'=>$q['title']);}
        return self::respond(array('day'=>PK_Store::today(),'title'=>$p['title'],'story'=>$p['story'],'difficulty'=>$p['difficulty'],'number'=>(new DateTimeImmutable('2026-12-01'))->diff(new DateTimeImmutable(PK_Store::today()))->days+1,'next'=>(new DateTimeImmutable('tomorrow',new DateTimeZone('Europe/Belgrade')))->format(DATE_ATOM),'round'=>$existing?PK_Store::view($existing):null,'preview'=>PK_Store::preview($p,PK_Store::today()),'statistics'=>self::statistics($existing),'account'=>self::account(),'practice'=>$practice,'archive'=>$archive));
    }
    public static function statistics(?array $row): ?array {
        if(!$row||$row['scope']!=='daily'||!class_exists('DI_Daily_Scores'))return null;
        $state=json_decode($row['state'],true);if($state['status']!=='completed')return null;
        $entries=DI_Daily_Scores::actors_with_points(PK_SLUG,$row['day_key']);
        return DI_Daily_Scores::summarize($entries,DI_Game_Stats::round_key(PK_SLUG,$row['round_id'],$row['day_key']),(int)$state['score']);
    }
    public static function account(): ?array {
        if(!get_current_user_id()||!class_exists('DI_Players'))return null;
        $metrics=DI_Players::metrics(get_current_user_id());$board=DI_Players::ranking(PK_SLUG);
        return array('streak'=>(int)$metrics['streak'],'rank'=>$board['mine']['rank']??null);
    }
    public static function start(WP_REST_Request $r) {
        $mode=$r->get_param('mode')??'daily';$day=PK_Store::today();$scope='daily';$p=null;
        if($mode==='test'){if(!current_user_can('manage_options'))return new WP_Error('pk_test','Nedozvoljen pregled.',array('status'=>403));$key=$r->get_param('puzzle');if(!is_string($key)||!($p=PK_Content::by_key($key)))return new WP_Error('pk_puzzle','Nema zagonetke.',array('status'=>404));$scope='test-'.substr($key,0,48);
        }elseif($mode==='practice'){$id=$r->get_param('puzzle');if(!is_string($id))return new WP_Error('pk_puzzle','Izaberi vežbu.',array('status'=>400));foreach(PK_Content::all(true) as $row)if($row['puzzle_id']===$id)$p=json_decode($row['payload'],true);if(!$p)return new WP_Error('pk_puzzle','Nema vežbe.',array('status'=>404));$scope='practice-'.$p['id'];
        }elseif($mode==='archive'){$d=$r->get_param('day');if(!is_string($d)||!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$d)||$d>=$day)return new WP_Error('pk_day','Izaberi prethodni izazov.',array('status'=>400));$found=false;foreach(PK_Content::archives() as $row)if($row['day_key']===$d)$found=true;if(!$found)return new WP_Error('pk_archive','Nije u arhivi.',array('status'=>404));$day=$d;$scope='archive-'.$day;
        }elseif($mode!=='daily')return new WP_Error('pk_mode','Nepoznat režim.',array('status'=>400));
        if($mode==='daily'&&!pk_active())$scope='test-daily';return self::respond(PK_Store::start($scope,$day,$p));
    }
    public static function owned(WP_REST_Request $r) {
        $id=$r->get_param('id');if(!is_string($id)||!preg_match('/^[a-f0-9]{32}$/D',$id))return new WP_Error('pk_round','Nema partije.',array('status'=>404));$row=PK_Store::row($id);
        if(!$row||!hash_equals($row['identity_key'],PK_Store::actor(false,$row['day_key'])))return new WP_Error('pk_owner','Partija nije dostupna.',array('status'=>404));
        if(strpos($row['scope'],'test')===0&&!current_user_can('manage_options'))return new WP_Error('pk_test','Nedozvoljen pregled.',array('status'=>403));return $row;
    }
    public static function state(WP_REST_Request $r) {$row=self::owned($r);if(is_wp_error($row))return $row;PK_Store::sync($row);return self::respond(PK_Store::view($row));}
    public static function action(WP_REST_Request $r) {$row=self::owned($r);return is_wp_error($row)?$row:self::respond(PK_Store::mutate($row,$r->get_json_params()));}
    public static function report(WP_REST_Request $r) {
        $row=self::owned($r);if(is_wp_error($row))return $row;$category=$r->get_param('category');$description=$r->get_param('description');
        if(!in_array($category,array('render','mechanism','unsolvable','score','progress','translation','other'),true)||!is_string($description)||strlen(trim($description))<10||strlen($description)>2000)return new WP_Error('pk_report','Opiši problem u 10–2000 znakova.',array('status'=>400));
        if(!DI_Account_Rate::allow('pk-report',3,HOUR_IN_SECONDS,$row['identity_key'],30))return new WP_Error('pk_rate','Sačekaj pre sledeće prijave.',array('status'=>429));
        $p=json_decode($row['snapshot'],true);$s=json_decode($row['state'],true);global $wpdb;$n=$wpdb->insert(PK_Content::table('reports'),array('round_id'=>$row['round_id'],'category'=>$category,'description'=>sanitize_textarea_field($description),'diagnostic'=>wp_json_encode(array('puzzle'=>$p['id'],'version'=>$p['version'],'game'=>PK_VERSION,'state'=>$s['values'])),'created_at'=>gmdate('Y-m-d H:i:s')));
        return $n?self::respond(array('saved'=>true)):new WP_Error('pk_save','Prijava nije sačuvana.',array('status'=>503));
    }
}
add_action('rest_api_init',static function(){foreach(array('bootstrap'=>array('GET','bootstrap'),'start'=>array('POST','start'),'state'=>array('GET','state'),'action'=>array('POST','action'),'report'=>array('POST','report')) as $path=>$route)register_rest_route(PK_Store::NS,'/'.$path,array('methods'=>$route[0],'permission_callback'=>array('PK_API','permit'),'callback'=>array('PK_API',$route[1])));});
