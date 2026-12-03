<?php
defined('ABSPATH') || exit;

final class DI_Account_Lock {
    // WP options have a unique name. INSERT IGNORE avoids add_option's upsert
    // when two requests pass its cached existence check simultaneously.
    public static function acquire($key) {
        global $wpdb;
        $old=$wpdb->get_var($wpdb->prepare("SELECT option_value FROM {$wpdb->options} WHERE option_name=%s",$key));
        if($old!==null && (int)$old<time()-60){
            $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name=%s AND option_value=%s",$key,$old));
        }
        $lease=time().':'.bin2hex(random_bytes(12));
        $inserted=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'no')",$key,$lease));
        wp_cache_delete($key,'options');wp_cache_delete('notoptions','options');
        return $inserted===1?$lease:false;
    }
    public static function release($key,$lease) {
        global $wpdb;
        // An expired request must never release a newer request's lease.
        $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name=%s AND option_value=%s",$key,$lease));
        wp_cache_delete($key,'options');wp_cache_delete('notoptions','options');
    }
}


final class DI_Account_Rate {
    public static function client_id() {
        $value=$_COOKIE['di_client']??'';
        if(!is_string($value) || !preg_match('/^[a-f0-9]{32}$/D',$value)){
            $value=bin2hex(random_bytes(16));$_COOKIE['di_client']=$value;
            if(!headers_sent()){setcookie('di_client',$value,array('expires'=>time()+30*DAY_IN_SECONDS,'path'=>wp_parse_url(home_url('/'),PHP_URL_PATH)?:'/','secure'=>is_ssl(),'httponly'=>true,'samesite'=>'Lax'));}
        }
        return $value;
    }
    public static function allow($bucket,$maximum,$window,$identity,$ip_maximum) {
        $ip=(string)($_SERVER['REMOTE_ADDR']??'unknown');$period=(int)floor(time()/$window);
        $buckets=array('ip:'.$ip=>$ip_maximum,'actor:'.$identity=>$maximum);
        foreach($buckets as $actor=>$limit){
            $key='di_rate_'.substr(hash_hmac('sha256',$bucket.':'.$actor.':'.$period,wp_salt('nonce')),0,40);
            $n=(int)get_transient($key);if($n>=$limit){return false;}
            set_transient($key,$n+1,$window+MINUTE_IN_SECONDS);
        }
        return true;
    }
    public static function actor() {return get_current_user_id()?'user:'.get_current_user_id():'guest:'.self::client_id();}
}
