<?php
defined('ABSPATH') || exit;

final class OKO_Rounds {
    public static function install() {
        if(!wp_next_scheduled('oko_rounds_cleanup'))wp_schedule_event(time()+DAY_IN_SECONDS,'daily','oko_rounds_cleanup');
        if ((int)get_option('oko_rounds_schema')===1) return;
        global $wpdb;require_once ABSPATH.'wp-admin/includes/upgrade.php';$t=$wpdb->prefix.'oko_rounds';$charset=$wpdb->get_charset_collate();
        dbDelta("CREATE TABLE $t (
            day_key date NOT NULL,
            identity_key char(64) NOT NULL,
            payload longtext NOT NULL,
            answers longtext NOT NULL,
            revision smallint unsigned NOT NULL DEFAULT 0,
            PRIMARY KEY  (day_key,identity_key)
        ) $charset;");
        if ($wpdb->get_var("SHOW TABLES LIKE '$t'")===$t) update_option('oko_rounds_schema',1,false);
    }
    public static function identity($create=false) {
        $cookie=$_COOKIE['oko_player']??'';$guest='';
        if (is_string($cookie) && preg_match('/^([a-f0-9]{48})\.([a-f0-9]{64})$/D',$cookie,$m) && hash_equals(hash_hmac('sha256','oko:cookie:'.$m[1],wp_salt('auth')),$m[2])) $guest=hash_hmac('sha256','oko:guest:'.$m[1],wp_salt('auth'));
        if ($guest && !is_user_logged_in() && class_exists('DI_Players') && DI_Players::guest_claimed('oko-kustosa',$guest)) $guest='';
        if (!$guest && $create && !headers_sent()) {
            $id=bin2hex(random_bytes(24));$value=$id.'.'.hash_hmac('sha256','oko:cookie:'.$id,wp_salt('auth'));
            setcookie('oko_player',$value,array('expires'=>time()+31*DAY_IN_SECONDS,'path'=>'/','secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));$_COOKIE['oko_player']=$value;
            $guest=hash_hmac('sha256','oko:guest:'.$id,wp_salt('auth'));
        }
        return class_exists('DI_Players') ? DI_Players::identity('oko-kustosa',$guest) : $guest;
    }
    public static function token($actor,$day) {return hash_hmac('sha256','oko:request:'.$day.':'.$actor,wp_salt('nonce'));}
    public static function permission($request) {
        $actor=self::identity();$day=$request->get_param('day');
        if (!$actor || !is_string($day) || !$request->is_json_content_type() || !hash_equals(self::token($actor,$day),(string)$request->get_header('X-OKO-Token'))) return new WP_Error('oko_session','Osveži stranicu i pokušaj ponovo.',array('status'=>403));
        return true;
    }
    public static function row($actor,$day) {global $wpdb;return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}oko_rounds WHERE day_key=%s AND identity_key=%s",$day,$actor),ARRAY_A);}
    public static function round($actor,$date) {$row=self::row($actor,$date->format('Y-m-d'));return $row?json_decode($row['payload'],true):OKO_Game::round($date);}
    public static function record($actor,$day,$round,$answers) {
        $points=0;foreach ($answers as $i=>$value) {$g=OKO_Game::grade($round,$i,$value);if(is_wp_error($g))return null;$points+=$g['points'];}
        $result = count($answers) === 4 ? $points : null;
        if (class_exists('DI_Players')) DI_Players::record('oko-kustosa',$actor,$day,count($answers),4,$result);
        return $result;
    }
    public static function sync() { $actor=self::identity();$day=OKO_Game::today()->format('Y-m-d');$row=self::row($actor,$day);if($row)self::record($actor,$day,json_decode($row['payload'],true),json_decode($row['answers'],true)); }
    public static function state($request) {
        $day=$request->get_param('day');if($day!==OKO_Game::today()->format('Y-m-d')) return new WP_Error('oko_date','Stigla je nova umetnina dana. Osveži stranicu.',array('status'=>409));
        $actor=self::identity();$row=self::row($actor,$day);$answers=$row?json_decode($row['answers'],true):array();
        return new WP_REST_Response(array('answers'=>$answers,'revision'=>(int)($row['revision']??0)),200,array('Cache-Control'=>'private, no-store, max-age=0'));
    }
    public static function answer($request) {
        global $wpdb;$day=$request->get_param('day');$today=OKO_Game::today();$actor=self::identity();
        if ($day!==$today->format('Y-m-d')) return new WP_Error('oko_date','Stigla je nova umetnina dana. Osveži stranicu.',array('status'=>409));
        $table=$wpdb->prefix.'oko_rounds';$row=self::row($actor,$day);$round=self::round($actor,$today);
        $all=$request->get_param('answers');
        if ($all!==null) {
            if (!$row || count(json_decode($row['answers'],true))!==4 || $all!==json_decode($row['answers'],true)) return new WP_Error('oko_result','Najpre odgovori redom na sva pitanja.',array('status'=>409));
            return OKO_Game::result($round,$all);
        }
        $step=$request->get_param('step');$guess=$request->get_param('guess');$feedback=OKO_Game::grade($round,$step,$guess);if(is_wp_error($feedback))return $feedback;
        if (!$row) {
            if ($step!==0) return new WP_Error('oko_order','Najpre odgovori na prvo pitanje.',array('status'=>409));
            $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $table (day_key,identity_key,payload,answers) VALUES (%s,%s,%s,'[]')",$day,$actor,wp_json_encode($round)));
        }
        for($attempt=0;$attempt<4;$attempt++) {
            $row=self::row($actor,$day);if(!$row)break;$round=json_decode($row['payload'],true);$answers=json_decode($row['answers'],true);$feedback=OKO_Game::grade($round,$step,$guess);if(is_wp_error($feedback))return $feedback;
            if($step<count($answers)) {
                if($answers[$step]!==$feedback['value'])return new WP_Error('oko_locked','Odgovor je već sačuvan. Osveži stranicu za nastavak.',array('status'=>409));
                self::record($actor,$day,$round,$answers);return new WP_REST_Response($feedback,200,array('Cache-Control'=>'private, no-store, max-age=0'));
            }
            if($step!==count($answers))return new WP_Error('oko_order','Najpre odgovori na prethodno pitanje.',array('status'=>409));
            $answers[]=$feedback['value'];$saved=$wpdb->update($table,array('answers'=>wp_json_encode($answers),'revision'=>(int)$row['revision']+1),array('day_key'=>$day,'identity_key'=>$actor,'revision'=>$row['revision']));
            if($saved===false)break;
            if ($saved) {
                $score = self::record($actor, $day, $round, $answers);
                do_action('dnevne_igre_daily_round_activity', 'oko-kustosa', $actor, $day, count($answers) === 4, $score);
                return new WP_REST_Response($feedback, 200, array('Cache-Control'=>'private, no-store, max-age=0'));
            }
        }
        return new WP_Error('oko_save','Odgovor još nije sačuvan. Pokušaj ponovo.',array('status'=>503));
    }
}
add_action('admin_init',array('OKO_Rounds','install'));
add_action('template_redirect',static function(){if(oko_game_page()){OKO_Rounds::install();OKO_Rounds::identity(true);}},1);

add_action('oko_rounds_cleanup',static function(){global $wpdb;$limit=OKO_Game::today()->modify('-30 days')->format('Y-m-d');$wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->prefix}oko_rounds WHERE day_key < %s",$limit));});
