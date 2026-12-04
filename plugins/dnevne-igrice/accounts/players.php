<?php
defined('ABSPATH') || exit;

final class DI_Players {
    public static function table() { global $wpdb; return $wpdb->prefix.'di_player_days'; }
    public static function today() { return wp_date('Y-m-d',null,new DateTimeZone('Europe/Belgrade')); }
    public static function install() {
        if ((int)get_option('di_players_schema')===1) return;
        global $wpdb; require_once ABSPATH.'wp-admin/includes/upgrade.php';$table=self::table();$claims=$wpdb->prefix.'di_player_claims';$charset=$wpdb->get_charset_collate();
        dbDelta("CREATE TABLE $table (
            user_id bigint(20) unsigned NOT NULL,
            game_key varchar(64) NOT NULL,
            played_on date NOT NULL,
            identity_key char(64) NOT NULL,
            progress smallint unsigned NOT NULL DEFAULT 0,
            total smallint unsigned NOT NULL DEFAULT 0,
            points smallint unsigned NULL,
            season smallint unsigned NOT NULL DEFAULT 1,
            started_at datetime NULL,
            completed_at datetime NULL,
            PRIMARY KEY  (user_id,game_key,played_on),
            UNIQUE KEY identity_day (game_key,played_on,identity_key),
            KEY board (game_key,season,played_on,points)
        ) $charset;");
        dbDelta("CREATE TABLE $claims (
            game_key varchar(64) NOT NULL,
            guest_key char(64) NOT NULL,
            user_id bigint(20) unsigned NOT NULL,
            PRIMARY KEY  (game_key,guest_key)
        ) $charset;");
        if ($wpdb->get_var("SHOW TABLES LIKE '$table'")===$table) update_option('di_players_schema',1,false);
    }
    public static function ready() { return (int)get_option('di_players_schema')===1; }
    public static function games() { return array_filter(DI_Game_Hub::games(),static function($game,$slug){return DI_Game_Hub::status($slug)==='active';},ARRAY_FILTER_USE_BOTH); }
    public static function season($game) { return strpos($game,'srbija-')===0 && class_exists('SND_Scoring') ? (int)SND_Scoring::rules()['season'] : 1; }
    public static function row($user,$game,$day) { global $wpdb; return self::ready()?$wpdb->get_row($wpdb->prepare('SELECT * FROM '.self::table().' WHERE user_id=%d AND game_key=%s AND played_on=%s',$user,$game,$day),ARRAY_A):null; }
    public static function native($game,$actor,$day) {
        if (!$actor) return null; global $wpdb;
        $tables=array('trag-krune'=>array('tk_rounds','day_key','identity_key'),'vukov-vez'=>array('vv_players','day','actor'),'oko-kustosa'=>array('oko_rounds','day_key','identity_key'));
        if (!isset($tables[$game])) return apply_filters('di_player_native_row', null, $game, $actor, $day);
        list($suffix,$date,$identity)=$tables[$game];$table=$wpdb->prefix.$suffix;
        if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s',$wpdb->esc_like($table)))!==$table) return null;
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE $date=%s AND $identity=%s",$day,$actor),ARRAY_A);
    }
    public static function guest_claimed($game,$actor) {global $wpdb;return self::ready() && $actor ? (int)$wpdb->get_var($wpdb->prepare("SELECT user_id FROM {$wpdb->prefix}di_player_claims WHERE game_key=%s AND guest_key=%s",$game,$actor)) : 0;}
    // An account keeps the original server-side actor. No token/history rewriting or double analytics.
    public static function identity($game,$guest='',$legacy='',$day='') {
        $user=get_current_user_id();if (!self::ready()) return $legacy?:$guest;
        if (!$user) return $guest && self::guest_claimed($game,$guest) ? '' : $guest;
        $day=$day?:self::today();$old=self::row($user,$game,$day);
        if ($old && (!$guest || !empty($old['started_at']) || self::native($game,$old['identity_key'],$day) || !self::native($game,$guest,$day))) return $old['identity_key'];
        global $wpdb;$claims=$wpdb->prefix.'di_player_claims';
        $actor=$legacy && self::native($game,$legacy,$day) ? $legacy : '';
        if (!$actor && $guest && self::native($game,$guest,$day)) {
            $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $claims (game_key,guest_key,user_id) VALUES (%s,%s,%d)",$game,$guest,$user));
            $owner=(int)$wpdb->get_var($wpdb->prepare("SELECT user_id FROM $claims WHERE game_key=%s AND guest_key=%s",$game,$guest));
            if ($owner===$user) $actor=$guest;
        }
        if (!$actor) $actor=$legacy?:hash_hmac('sha256','di:user:'.$user.':'.$game,wp_salt('auth'));
        if ($old && $actor!==$old['identity_key']) $wpdb->update(self::table(),array('identity_key'=>$actor),array('user_id'=>$user,'game_key'=>$game,'played_on'=>$day,'identity_key'=>$old['identity_key'],'started_at'=>null));
        $wpdb->query($wpdb->prepare('INSERT IGNORE INTO '.self::table().' (user_id,game_key,played_on,identity_key,season) VALUES (%d,%s,%s,%s,%d)',$user,$game,$day,$actor,self::season($game)));
        $saved=self::row($user,$game,$day);
        if (!$saved) return ''; // Never continue an unbound/foreign part when storage fails.
        return $saved['identity_key'];
    }
    public static function record($game,$actor,$day,$progress,$total,$points=null,$season=null) {
        $user=get_current_user_id();if (!$user || !self::ready() || !isset(self::games()[$game])) return true;
        $row=self::row($user,$game,$day);if (!$row || !hash_equals($row['identity_key'],$actor)) return false;
        $progress=max(0,min((int)$total,(int)$progress));$total=(int)$total;
        if ($total<1 || $total>100 || ($points!==null && (!is_int($points)||$points<0||$points>100||$progress!==$total))) return false;
        if ($row['completed_at']) return true;
        global $wpdb;$now=gmdate('Y-m-d H:i:s');$values=array('progress'=>max((int)$row['progress'],$progress),'total'=>$total,'season'=>$season??self::season($game));
        $values['started_at']=$row['started_at']?:$now;
        if ($points!==null) {$values['points']=$points;$values['completed_at']=$now;$values['started_at']=$row['started_at']?:$now;}
        return $wpdb->update(self::table(),$values,array('user_id'=>$user,'game_key'=>$game,'played_on'=>$day,'completed_at'=>null))!==false;
    }
    public static function sync() {
        if (!is_user_logged_in() || !self::ready()) return;
        $day=self::today();
        if (class_exists('VV_Game')) {
            $actor=VV_Game::actor(false);$row=self::native('vukov-vez',$actor,$day);
            if ($row) { $history=json_decode($row['history'],true);$attempts=$history['attempts']??$history??array();$solved=count(array_filter($attempts,static function($v){return is_array($v)&&count($v)===2&&$v[0]===$v[1];})); self::record('vukov-vez',$actor,$day,$solved,10,$row['completed_at']?(int)$row['score']:null); }
        }
        if (class_exists('TK_Daily')) TK_Daily::sync_account();
        if (class_exists('OKO_Game') && method_exists('OKO_Game','account_sync')) OKO_Game::account_sync();
        self::sync_geography();
        do_action('dnevne_igre_sync_players');
    }
    public static function migrate_geography_batch() {
        if(!self::ready()||!class_exists('SND_Ranking')||!SND_Ranking::ready())return;
        global $wpdb;$cursor=(int)get_option('di_snd_history_cursor',0);$source=SND_Ranking::table();$rows=$wpdb->get_results($wpdb->prepare("SELECT r.* FROM $source r INNER JOIN {$wpdb->users} u ON u.ID=r.user_id WHERE r.id>%d AND r.mode='daily' AND r.points IS NOT NULL ORDER BY r.id ASC LIMIT 200",$cursor),ARRAY_A);$map=DI_Game_Hub::geographic_games();
        foreach($rows as $row){if(!isset($map[$row['kind']]))continue;$game=$map[$row['kind']][0];$actor=hash_hmac('sha256','snd:'.$row['game_id'],wp_salt('auth'));$points=(int)$row['points'];if($points<0||$points>100)continue;
            $saved=$wpdb->query($wpdb->prepare('INSERT IGNORE INTO '.self::table().' (user_id,game_key,played_on,identity_key,progress,total,points,season,started_at,completed_at) VALUES (%d,%s,%s,%s,1,1,%d,%d,%s,%s)',(int)$row['user_id'],$game,$row['played_on'],$actor,$points,(int)$row['season'],$row['completed_at'],$row['completed_at']));if($saved===false)return;
            update_option('di_snd_history_cursor',(int)$row['id'],false);
        }
        if(count($rows)===200&&!wp_next_scheduled('di_player_history_migrate'))wp_schedule_single_event(time()+20,'di_player_history_migrate');
    }
    public static function sync_geography() {
        if (!class_exists('SND_Ranking') || !SND_Ranking::ready() || !self::ready()) return;
        global $wpdb;$id=get_current_user_id();$map=DI_Game_Hub::geographic_games();
        $rows=$wpdb->get_results($wpdb->prepare('SELECT * FROM '.SND_Ranking::table()." WHERE user_id=%d AND mode='daily' ORDER BY season DESC,id ASC",$id),ARRAY_A);
        foreach ($rows as $row) {
            if (!isset($map[$row['kind']])) continue;$game=$map[$row['kind']][0];
            $actor=hash_hmac('sha256','snd:'.$row['game_id'],wp_salt('auth'));
            $existing=self::row($id,$game,$row['played_on']);
            if ($existing && $existing['identity_key']!==$actor) continue;
            $wpdb->query($wpdb->prepare('INSERT IGNORE INTO '.self::table().' (user_id,game_key,played_on,identity_key,season,started_at) VALUES (%d,%s,%s,%s,%d,%s)',$id,$game,$row['played_on'],$actor,(int)$row['season'],gmdate('Y-m-d H:i:s')));
            $total=1;$progress=$row['points']!==null?1:0;
            if($row['played_on']===self::today()&&class_exists('SND_Progress')){$active=SND_Progress::active($id,$row['kind'],'daily');if($active&&($active['state']['game_id']??'')===$row['game_id']){$state=$active['state'];$total=1+count($state['challenge']['questions']);$progress=$state['stage']==='complete'?$total:(($state['stage']==='guess'?0:1)+count($state['answers']));}}
            self::record($game,$actor,$row['played_on'],$progress,$total,$row['points']!==null?(int)$row['points']:null,(int)$row['season']);
        }
    }
    public static function clean_alias($alias) { if (!is_string($alias)) return ''; $alias=trim(sanitize_text_field($alias));return (function_exists('mb_strlen')?mb_strlen($alias):strlen($alias))>=2 && (function_exists('mb_strlen')?mb_strlen($alias):strlen($alias))<=32 && strpos($alias,'@')===false ? $alias : ''; }
    public static function profile($id) { $p=get_user_meta($id,'di_player_profile',true);return is_array($p)?$p:(array)get_user_meta($id,'snd_rank_profile',true); }
    public static function alias($id) { $p=self::profile($id);return self::clean_alias($p['alias']??'')?:'Igrač '.strtoupper(substr(hash_hmac('sha256','rank:'.$id,wp_salt('auth')),0,6)); }
    public static function favorites($id) { $f=get_user_meta($id,'di_player_favorites',true);return is_array($f)?$f:array(); }
    public static function save_favorites($id,$favorites) {
        $allowed=array_map('strval',array_column(dnevne_igrice_games(),'id'));$clean=array();
        foreach ($favorites as $game) { if ((is_string($game)||is_int($game)) && in_array((string)$game,$allowed,true)) $clean[]=(string)$game; }
        $clean=array_slice(array_values(array_unique($clean)),0,10);update_user_meta($id,'di_player_favorites',$clean);return $clean;
    }
    public static function metrics($id) {
        global $wpdb;$table=self::table();$m=$wpdb->get_row($wpdb->prepare("SELECT COUNT(*) done,AVG(points) average,MAX(points) best FROM $table WHERE user_id=%d AND points IS NOT NULL",$id),ARRAY_A);
        $days=array_fill_keys($wpdb->get_col($wpdb->prepare("SELECT DISTINCT played_on FROM $table WHERE user_id=%d AND points IS NOT NULL",$id)),true);$cursor=self::today();if(!isset($days[$cursor]))$cursor=(new DateTimeImmutable($cursor))->modify('-1 day')->format('Y-m-d');$streak=0;while(isset($days[$cursor])){++$streak;$cursor=(new DateTimeImmutable($cursor))->modify('-1 day')->format('Y-m-d');}$m['streak']=$streak;return $m;
    }
    public static function history($id,$limit=40,$offset=0,$game='') {global $wpdb;$where=$game?$wpdb->prepare(' AND game_key=%s',$game):'';return $wpdb->get_results($wpdb->prepare('SELECT * FROM '.self::table()." WHERE user_id=%d AND completed_at IS NOT NULL $where ORDER BY played_on DESC,completed_at DESC LIMIT %d OFFSET %d",$id,$limit,$offset),ARRAY_A);}
    public static function ranking($game,$period='day',$page=1) {
        global $wpdb;$where=$wpdb->prepare('r.game_key=%s AND r.season=%d AND r.points IS NOT NULL',$game,self::season($game));
        if ($period==='day') $where.=$wpdb->prepare(' AND r.played_on=%s',self::today());
        elseif ($period==='month') $where.=$wpdb->prepare(' AND r.played_on >= %s',substr(self::today(),0,7).'-01');
        $base='SELECT r.user_id,SUM(r.points) points,COUNT(*) days,AVG(r.points) average FROM '.self::table()." r INNER JOIN {$wpdb->users} u ON u.ID=r.user_id WHERE $where GROUP BY r.user_id";
        // Only public nicknames; private profiles have no public detail route. Hide preference covers old SND users too.
        $all=$wpdb->get_results($base.' ORDER BY points DESC,r.user_id ASC',ARRAY_A);update_meta_cache('user',array_column($all,'user_id'));$rows=array();$rank=0;$last=null;
        foreach ($all as $row) {if (!empty(self::profile((int)$row['user_id'])['hidden'])) continue;$position=count($rows)+1;if ($last!==(int)$row['points']) $rank=$position;$last=(int)$row['points'];$rows[]=array('rank'=>$rank,'nickname'=>self::alias($row['user_id']),'points'=>(int)$row['points'],'days'=>(int)$row['days'],'average'=>(float)$row['average'],'me'=>(int)$row['user_id']===get_current_user_id());}
        $mine=array_values(array_filter($rows,static function($r){return $r['me'];}));
        return array('rows'=>array_slice($rows,($page-1)*25,25),'count'=>count($rows),'mine'=>$mine[0]??null);
    }
    public static function erase($id) {do_action('dnevne_igre_erase_player', $id);global $wpdb;if (self::ready()) {$owned=$wpdb->get_results($wpdb->prepare('SELECT game_key,identity_key FROM '.self::table().' WHERE user_id=%d',$id),ARRAY_A);foreach($owned as $entry){$map=array('trag-krune'=>array('tk_rounds','identity_key'),'vukov-vez'=>array('vv_players','actor'),'oko-kustosa'=>array('oko_rounds','identity_key'));if(isset($map[$entry['game_key']])){list($suffix,$key)=$map[$entry['game_key']];$wpdb->delete($wpdb->prefix.$suffix,array($key=>$entry['identity_key']));}}$wpdb->delete(self::table(),array('user_id'=>$id));$wpdb->delete($wpdb->prefix.'di_player_claims',array('user_id'=>$id));}foreach(array('di_player_profile','di_player_favorites') as $key)delete_user_meta($id,$key);}
}
add_action('deleted_user',array('DI_Players','erase'));

add_filter('wp_privacy_personal_data_exporters',static function($exporters){$exporters['di-players']=array('exporter_friendly_name'=>'Dnevne igre — profil i rezultati','callback'=>static function($email,$page=1){$user=get_user_by('email',$email);$data=array();if($user){if($page===1){$data[]=array('group_id'=>'di-profile','group_label'=>'Dnevne igre','item_id'=>'di-profile-'.$user->ID,'data'=>array(array('name'=>'Nadimak','value'=>DI_Players::alias($user->ID)),array('name'=>'Omiljene igre','value'=>implode(', ',DI_Players::favorites($user->ID)))));}$rows=$GLOBALS['wpdb']->get_results($GLOBALS['wpdb']->prepare('SELECT * FROM '.DI_Players::table().' WHERE user_id=%d ORDER BY played_on DESC LIMIT 100 OFFSET %d',$user->ID,($page-1)*100),ARRAY_A);foreach($rows as $row)$data[]=array('group_id'=>'di-results','group_label'=>'Dnevni rezultati','item_id'=>'di-result-'.$row['game_key'].'-'.$row['played_on'],'data'=>array(array('name'=>'Igra','value'=>$row['game_key']),array('name'=>'Datum','value'=>$row['played_on']),array('name'=>'Poeni','value'=>$row['points']===null?'Partija u toku':$row['points']),array('name'=>'Napredak','value'=>$row['progress'].' / '.$row['total']),array('name'=>'Odgovori','value'=>wp_json_encode(DI_Players::native($row['game_key'],$row['identity_key'],$row['played_on'])['answers']??DI_Players::native($row['game_key'],$row['identity_key'],$row['played_on'])['history']??array()))));}return array('data'=>$data,'done'=>count($rows??array())<100);});return $exporters;});
add_filter('wp_privacy_personal_data_erasers',static function($erasers){$erasers['di-players']=array('eraser_friendly_name'=>'Dnevne igre — profil i rezultati','callback'=>static function($email,$page=1){$user=get_user_by('email',$email);if($user){DI_Players::erase($user->ID);if(class_exists('SND_Analytics'))SND_Analytics::privacy_erase($email);if(class_exists('SND_Ranking'))SND_Ranking::delete_user($user->ID);delete_user_meta($user->ID,'snd_progress_v2');}return array('items_removed'=>(bool)$user,'items_retained'=>false,'messages'=>array(),'done'=>true);});return $erasers;});

add_action('di_player_history_migrate',array('DI_Players','migrate_geography_batch'));
