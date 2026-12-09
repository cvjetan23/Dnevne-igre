<?php
defined('ABSPATH') || exit;
final class PK_Store {
    const NS='pod-kljucem/v1';
    public static function today(): string {return wp_date('Y-m-d',null,new DateTimeZone('Europe/Belgrade'));}
    public static function install(): void {
        if(!wp_next_scheduled('pk_maintenance'))wp_schedule_event(time()+HOUR_IN_SECONDS,'hourly','pk_maintenance');
        if((int)get_option('pk_schema')===1)return;
        global $wpdb;require_once ABSPATH.'wp-admin/includes/upgrade.php';$c=$wpdb->get_charset_collate();PK_Content::install();
        dbDelta('CREATE TABLE '.PK_Content::table('rounds')." (
            round_id char(32) NOT NULL,
            identity_key char(64) NOT NULL,
            user_id bigint unsigned NOT NULL DEFAULT 0,
            day_key date NOT NULL,
            scope varchar(80) NOT NULL,
            snapshot longtext NOT NULL,
            state longtext NOT NULL,
            revision int unsigned NOT NULL DEFAULT 0,
            started_synced tinyint unsigned NOT NULL DEFAULT 0,
            finished_synced tinyint unsigned NOT NULL DEFAULT 0,
            updated_at datetime NOT NULL,
            PRIMARY KEY  (round_id),
            UNIQUE KEY actor_day (identity_key,day_key,scope),
            KEY user_id (user_id),
            KEY sync_flags (scope,started_synced,finished_synced)
        ) $c ENGINE=InnoDB;");
        dbDelta('CREATE TABLE '.PK_Content::table('receipts')." (
            round_id char(32) NOT NULL,
            request_id varchar(64) NOT NULL,
            request_hash char(64) NOT NULL,
            response longtext NOT NULL,
            PRIMARY KEY  (round_id,request_id)
        ) $c ENGINE=InnoDB;");
        dbDelta('CREATE TABLE '.PK_Content::table('reports')." (
            id bigint unsigned NOT NULL AUTO_INCREMENT,
            round_id char(32) NOT NULL,
            category varchar(32) NOT NULL,
            description text NOT NULL,
            diagnostic longtext NOT NULL,
            created_at datetime NOT NULL,
            PRIMARY KEY  (id)
        ) $c ENGINE=InnoDB;");
        if($wpdb->get_var('SHOW TABLES LIKE "'.PK_Content::table('rounds').'"')===PK_Content::table('rounds'))update_option('pk_schema',1,false);
        if(!wp_next_scheduled('pk_maintenance'))wp_schedule_event(time()+HOUR_IN_SECONDS,'hourly','pk_maintenance');
    }
    public static function guest(bool $create=false): string {
        $v=$_COOKIE['pk_player']??'';$id='';
        if(is_string($v)&&preg_match('/^([a-f0-9]{48})\.([a-f0-9]{64})$/D',$v,$m)&&hash_equals(hash_hmac('sha256','pk:cookie:'.$m[1],wp_salt('auth')),$m[2]))$id=hash_hmac('sha256','pk:guest:'.$m[1],wp_salt('auth'));
        if($id&&!is_user_logged_in()&&class_exists('DI_Players')&&DI_Players::guest_claimed(PK_SLUG,$id))$id='';
        if(!$id&&$create&&!headers_sent()){$raw=bin2hex(random_bytes(24));$value=$raw.'.'.hash_hmac('sha256','pk:cookie:'.$raw,wp_salt('auth'));setcookie('pk_player',$value,array('expires'=>time()+31*DAY_IN_SECONDS,'path'=>'/','secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));$_COOKIE['pk_player']=$value;$id=hash_hmac('sha256','pk:guest:'.$raw,wp_salt('auth'));}
        return $id;
    }
    public static function actor(bool $create=false,string $day=''): string {return class_exists('DI_Players')?DI_Players::identity(PK_SLUG,self::guest($create),'',$day):'';}
    public static function token(): string {$binding=get_current_user_id()?'user:'.get_current_user_id().':'.wp_get_session_token():self::guest();return $binding?hash_hmac('sha256','pk:csrf:'.$binding,wp_salt('nonce')):'';}
    public static function row(string $id): ?array {global $wpdb;return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.PK_Content::table('rounds').' WHERE round_id=%s',$id),ARRAY_A);}
    public static function native(string $actor,string $day): ?array {if((int)get_option('pk_schema')!==1)return null;global $wpdb;return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.PK_Content::table('rounds')." WHERE identity_key=%s AND day_key=%s AND scope='daily'",$actor,$day),ARRAY_A);}
    public static function start(string $scope,string $day,?array $p=null) {
        $key='pk_schedule_'.$day;$lease=DI_Account_Lock::acquire($key);
        if(!$lease)return new WP_Error('pk_busy','Pokušaj ponovo.',array('status'=>503));
        try{return self::start_locked($scope,$day,$p);}finally{DI_Account_Lock::release($key,$lease);}
    }
    private static function start_locked(string $scope,string $day,?array $p=null) {
        global $wpdb;$actor=self::actor(true,$day);if(!$actor)return new WP_Error('pk_identity','Osveži stranicu.',array('status'=>403));
        $p=$p??PK_Content::day($day);$state=array('values'=>PK_Engine::initial($p),'undo'=>array(),'moves'=>0,'hints'=>array(),'resets'=>0,'active'=>0,'last_seen'=>time(),'status'=>'in_progress','score'=>null,'started_at'=>gmdate('c'));
        $id=bin2hex(random_bytes(16));$table=PK_Content::table('rounds');
        $n=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO $table (round_id,identity_key,user_id,day_key,scope,snapshot,state,updated_at) VALUES (%s,%s,%d,%s,%s,%s,%s,%s)",$id,$actor,get_current_user_id(),$day,$scope,wp_json_encode($p),wp_json_encode($state),gmdate('Y-m-d H:i:s')));
        if($n===false)return new WP_Error('pk_save','Pokušaj ponovo.',array('status'=>503));
        $row=$wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE identity_key=%s AND day_key=%s AND scope=%s",$actor,$day,$scope),ARRAY_A);
        if(!$row)return new WP_Error('pk_save','Pokušaj ponovo.',array('status'=>503));self::sync($row);return self::view($row);
    }
    public static function view(array $row): array {
        $p=json_decode($row['snapshot'],true);$s=json_decode($row['state'],true);$parts=array();
        foreach($p['parts'] as $m){if(!PK_Engine::visible($m,$s['values']))continue;$public=array_intersect_key($m,array_flip(array('id','type','max','label','position','size','appearance','visual')));$public['value']=$s['values'][$m['id']];$public['targets']=array_values(array_unique(array_column(array_filter($m['actions'],static function($a)use($s,$m){return $a['from']===$s['values'][$m['id']];}),'to')));$parts[]=$public;}
        $status=$s['status'];if($row['scope']==='daily'&&$row['day_key']!==self::today()&&$status==='in_progress')$status='expired';
        return array('id'=>$row['round_id'],'day'=>$row['day_key'],'scope'=>$row['scope'],'revision'=>(int)$row['revision'],'status'=>$status,'title'=>$p['title'],'inscription'=>$p['inscription']??null,'story'=>$p['story'],'difficulty'=>$p['difficulty'],'material'=>$p['material'],'construction'=>$p['construction']??null,'parts'=>$parts,'moves'=>$s['moves'],'hints'=>$s['hints'],'resets'=>$s['resets'],'active'=>$s['active'],'canUndo'=>count($s['undo'])>0,'potential'=>PK_Engine::score($s['moves'],$p['optimal'],count($s['hints']),$s['resets']),'score'=>$s['score'],'optimal'=>$status==='completed'?$p['optimal']:null,'artifact'=>$status==='completed'?$p['artifact']:null,'puzzle'=>$p['id'],'puzzleVersion'=>$p['version']);
    }
    /** Read-only scene, never a round or an analytics event. */
    public static function preview(array $p,string $day): array {
        $state=array('values'=>PK_Engine::initial($p),'undo'=>array(),'moves'=>0,'hints'=>array(),'resets'=>0,'active'=>0,'status'=>'not_started','score'=>null);
        return self::view(array('round_id'=>'preview','day_key'=>$day,'scope'=>'preview','revision'=>0,'snapshot'=>wp_json_encode($p),'state'=>wp_json_encode($state)));
    }
    public static function mutate(array $row,array $req) {
        global $wpdb;$id=$row['round_id'];$request=$req['requestId']??'';$version=$req['revision']??null;
        if(!is_string($request)||!preg_match('/^[a-zA-Z0-9-]{16,64}$/D',$request)||!is_int($version))return new WP_Error('pk_request','Neispravan zahtev.',array('status'=>400));
        $fingerprint=hash('sha256',wp_json_encode($req));$receipts=PK_Content::table('receipts');$table=PK_Content::table('rounds');
        $receipt=$wpdb->get_row($wpdb->prepare("SELECT * FROM $receipts WHERE round_id=%s AND request_id=%s",$id,$request),ARRAY_A);
        if($receipt)return hash_equals($receipt['request_hash'],$fingerprint)?json_decode($receipt['response'],true):new WP_Error('pk_reused','Request ID već koristi drugi zahtev.',array('status'=>409));
        if($version!==(int)$row['revision'])return new WP_Error('pk_conflict','Partija je promenjena u drugom tabu. Učitaj potvrđeno stanje.',array('status'=>409));
        $p=json_decode($row['snapshot'],true);$s=json_decode($row['state'],true);$command=$req['command']??'';
        if($command==='reset'&&$row['scope']!=='daily'){$s['status']='in_progress';$s['score']=null;}
        if($s['status']!=='in_progress')return new WP_Error('pk_locked','Ova partija je završena.',array('status'=>409));
        if($row['scope']==='daily'&&$row['day_key']!==self::today())return new WP_Error('pk_expired','Stigao je novi izazov. Stari možeš igrati u arhivi.',array('status'=>410));
        $elapsed=time()-$s['last_seen'];if($elapsed>=0&&$elapsed<=40)$s['active']+=$elapsed;$s['last_seen']=time();
        if($command==='move'){
            $part=$req['part']??'';$target=$req['target']??null;$tool=$req['tool']??'hand';if(!is_string($tool)||!in_array($tool,PK_Engine::TOOLS,true))return new WP_Error('pk_input','Nepoznat alat.',array('status'=>400));if(!is_string($part)||!is_int($target))return new WP_Error('pk_input','Neispravan potez.',array('status'=>400));
            $action=null;foreach($p['parts'] as $m)if($m['id']===$part)foreach($m['actions'] as $a)if($a['from']===$s['values'][$part]&&$a['to']===$target)$action=$a['id'];
            try{if(!$action)throw new InvalidArgumentException();$next=PK_Engine::apply($p,$s['values'],$part,$action,$tool);}catch(InvalidArgumentException $e){if($e->getMessage()==='tool')return new WP_Error('pk_tool','Ovaj alat ne naleže na taj deo.',array('status'=>422));return new WP_Error('pk_blocked','Mehanizam je blokiran. Istraži druge delove.',array('status'=>422));}
            $s['undo'][]=$s['values'];$s['undo']=array_slice($s['undo'],-128);$s['values']=$next;$s['moves']++;
        }elseif($command==='undo'){
            if(!$s['undo'])return new WP_Error('pk_undo','Nema prethodnog poteza.',array('status'=>422));$s['values']=array_pop($s['undo']);$s['moves']++;
        }elseif($command==='reset'){
            $workbench = ($p['construction']['assembly'] ?? '') === 'workbench-v1';
            if ($workbench || ($p['construction']['enclosure'] ?? '') === 'concealed') {
                try {
                    $motion_path = PK_Engine::reset_path($p, $s['values']);
                } catch (InvalidArgumentException $e) {
                    if ($workbench) return new WP_Error('pk_blocked','Mehanizam ne može da se vrati u početni položaj.',array('status'=>422));
                }
            }
            $s['values']=PK_Engine::initial($p);$s['undo']=array();$s['resets']++;
        }elseif($command==='hint'){
            $tier=count($s['hints']);if($tier>=3)return new WP_Error('pk_hints','Sva tri nagoveštaja su otkrivena.',array('status'=>422));
            $path=PK_Engine::solve($p,$s['values']);$next=$path[0]??null;$label=array('sr'=>'Vrati prethodni potez ili resetuj predmet.','en'=>'Undo your last move or reset the object.');
            if($tier===0)$label=$p['hint'];elseif($next){foreach($p['parts'] as $m)if($m['id']===$next['part']){foreach(array('sr','en') as $l)$label[$l]=($tier===1?($l==='sr'?'Istraži: ':'Examine: '):($l==='sr'?'Sledeći korak: ':'Next step: ')).$m['label'][$l];if($tier===2)foreach($m['actions'] as $a)if($a['id']===$next['action'])foreach(array('sr','en') as $l)$label[$l].=($l==='sr'?' → položaj ':' → position ').$a['to'];}}
            $s['hints'][]=$label;
        }elseif($command==='abandon'){$s['status']='abandoned';$s['score']=0;
        }elseif($command!=='heartbeat')return new WP_Error('pk_command','Nepoznata akcija.',array('status'=>400));
        if(PK_Engine::won($p,$s['values'])){$s['status']='completed';$s['score']=PK_Engine::score($s['moves'],$p['optimal'],count($s['hints']),$s['resets']);$s['completed_at']=gmdate('c');}
        $next=$row;$next['state']=wp_json_encode($s);$next['revision']=$version+1;$result=self::view($next);
        if (!empty($motion_path)) $result['motionPath'] = $motion_path;
        if($wpdb->query('START TRANSACTION')===false)return new WP_Error('pk_save','Potez nije potvrđen. Pokušaj ponovo.',array('status'=>503));
        $saved=$wpdb->query($wpdb->prepare("UPDATE $table SET state=%s, revision=revision+1,updated_at=%s WHERE round_id=%s AND revision=%d",$next['state'],gmdate('Y-m-d H:i:s'),$id,$version));
        if($saved!==1){$wpdb->query('ROLLBACK');$receipt=$wpdb->get_row($wpdb->prepare("SELECT * FROM $receipts WHERE round_id=%s AND request_id=%s",$id,$request),ARRAY_A);if($receipt&&hash_equals($receipt['request_hash'],$fingerprint))return json_decode($receipt['response'],true);return new WP_Error('pk_conflict','Učitaj potvrđeno stanje.',array('status'=>409));}
        if(!$wpdb->insert($receipts,array('round_id'=>$id,'request_id'=>$request,'request_hash'=>$fingerprint,'response'=>wp_json_encode($result)))){$wpdb->query('ROLLBACK');return new WP_Error('pk_save','Potez nije potvrđen. Pokušaj ponovo.',array('status'=>503));}
        if($wpdb->query('COMMIT')===false){$wpdb->query('ROLLBACK');return new WP_Error('pk_save','Proveri potvrđeno stanje.',array('status'=>503));}
        if ($row['scope'] === 'daily' && $command === 'move') {
            $finished = $s['status'] === 'completed';
            do_action('dnevne_igre_daily_round_activity', PK_SLUG, $id, $row['day_key'], $finished, $finished ? $s['score'] : null);
        }
        self::sync($next);return $result;
    }
    public static function sync(array $row): void {
        if($row['scope']!=='daily'||!pk_active())return;$s=json_decode($row['state'],true);global $wpdb;$table=PK_Content::table('rounds');
        if(empty($row['started_synced'])&&function_exists('dnevne_igrice_record_round')&&dnevne_igrice_record_round(PK_SLUG,$row['round_id'],$row['day_key'],false))$wpdb->update($table,array('started_synced'=>1),array('round_id'=>$row['round_id']));
        // Abandon is a confirmed0-point result but not a successful completed puzzle in analytics.
        if($s['status']==='completed'&&empty($row['finished_synced'])&&function_exists('dnevne_igrice_record_round')&&dnevne_igrice_record_round(PK_SLUG,$row['round_id'],$row['day_key'],true,(int)$s['score']))$wpdb->update($table,array('finished_synced'=>1),array('round_id'=>$row['round_id']));
        if(class_exists('DI_Players')&&get_current_user_id()){
            $actor=self::actor(false,$row['day_key']);if(hash_equals($row['identity_key'],$actor)){$wpdb->update($table,array('user_id'=>get_current_user_id()),array('round_id'=>$row['round_id']));DI_Players::record(PK_SLUG,$actor,$row['day_key'],$s['score']!==null?1:0,1,$s['score']===null?null:(int)$s['score']);}
        }
    }
    public static function account_sync(): void {$actor=self::actor();$r=self::native($actor,self::today());if($r)self::sync($r);}
    public static function maintenance(): void {
        global $wpdb;$table=PK_Content::table('rounds');$rows=$wpdb->get_results("SELECT * FROM $table WHERE scope='daily' AND (started_synced=0 OR (finished_synced=0 AND state LIKE '%\"status\":\"completed\"%')) ORDER BY updated_at DESC LIMIT 100",ARRAY_A);foreach($rows as $r)self::sync($r);
        $cut=gmdate('Y-m-d H:i:s',time()-90*DAY_IN_SECONDS);$ids=$wpdb->get_col($wpdb->prepare("SELECT round_id FROM $table WHERE updated_at<%s AND (user_id=0 OR scope<>'daily') LIMIT 500",$cut));foreach($ids as $id){$wpdb->delete(PK_Content::table('receipts'),array('round_id'=>$id));$wpdb->delete($table,array('round_id'=>$id));}$wpdb->query($wpdb->prepare('DELETE FROM '.PK_Content::table('reports').' WHERE created_at<%s',$cut));
    }
}
add_action('pk_maintenance',array('PK_Store','maintenance'));
