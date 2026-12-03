<?php
// Security integration checks. All credentials, certificates and users are local fixtures.
ob_start();
$root=getenv('WP_ROOT');
if(!$root || !is_file($root.'/wp-load.php')){fwrite(STDERR,"Set WP_ROOT.\n");exit(1);}
$_SERVER['REQUEST_URI']='/';$_SERVER['REQUEST_METHOD']='POST';$_SERVER['SERVER_PROTOCOL']='HTTP/1.1';
require $root.'/wp-load.php';
if(!in_array(wp_get_environment_type(),array('local','development'),true)){exit(1);}
require_once ABSPATH.'wp-admin/includes/user.php';
$gis=($argv[1]??'')==='shared'?'DI_Google_Identity':'SND_Google_Identity';
$gis_namespace=$gis==='DI_Google_Identity'?'dnevne-igre/v1':'srbija-na-dlanu/v1';
$original_https=$_SERVER['HTTPS']??null;
$fixture_home=static function(){return 'https://gis.example.invalid';};
add_filter('pre_option_home',$fixture_home);
$_SERVER['HTTPS']='on';
$origin=untrailingslashit(home_url('/'));
$client='1234567890-localtest.apps.googleusercontent.com';
$saved=array();foreach(array($gis::OPTION,$gis::CERTS,$gis::CERT_TIME,'snd_settings','di_account_settings','default_role') as $key){$saved[$key]=strpos($key,'snd_gis_')===0?get_transient($key):get_option($key,null);}
$users=array();$checks=0;$mail_count=0;$fetch_count=0;$certs=array();$original_user=get_current_user_id();$original_cookies=$_COOKIE;
function gis_check($ok,$message){global $checks;++$checks;if(!$ok){throw new RuntimeException($message);}}
function gis_b64($value){return rtrim(strtr(base64_encode($value),'+/','-_'),'=');}
function gis_jwt($claims,$key,$header=array()){
    $header=array_merge(array('alg'=>'RS256','typ'=>'JWT','kid'=>'test-key'),$header);
    $input=gis_b64(wp_json_encode($header)).'.'.gis_b64(wp_json_encode($claims));
    if($header['alg']==='HS256'){$signature=hash_hmac('sha256',$input,'fixture-only',true);}else{openssl_sign($input,$signature,$key,OPENSSL_ALGO_SHA256);}
    return $input.'.'.gis_b64($signature);
}
function gis_api($path,$data,$origin=null,$type='application/json'){
    $r=new WP_REST_Request('POST','/'.$GLOBALS['gis_namespace'].'/google-identity'.$path);
    $r->set_header('Origin',$origin===null?$GLOBALS['origin']:$origin);$r->set_header('Content-Type',$type);$r->set_body(wp_json_encode($data));
    return rest_do_request($r);
}
function gis_start($intent='login'){
    $r=gis_api('/challenge',array('intent'=>$intent));gis_check($r->get_status()===200,'Challenge starts');
    return $r->get_data()['nonce'];
}
function gis_claims($nonce,$subject='fixture-subject',$email='gis-fixture@example.invalid'){
    return array('iss'=>'https://accounts.google.com','aud'=>$GLOBALS['client'],'sub'=>$subject,'email'=>$email,'email_verified'=>true,'iat'=>time(),'exp'=>time()+3600,'nonce'=>$nonce);
}
$http_mock=static function($pre,$args,$url)use(&$fetch_count,&$certs){
    if($url!=='https://www.googleapis.com/oauth2/v1/certs'){return $pre;}
    ++$fetch_count;
    gis_check(!empty($args['sslverify'])&&$args['redirection']===0,'Certificate transport verifies TLS and disallows redirects');
    return array('headers'=>array('cache-control'=>'public, max-age=3600'),'body'=>wp_json_encode($certs),'response'=>array('code'=>200,'message'=>'OK'),'cookies'=>array());
};
$mail_mock=static function($pre,$atts)use(&$mail_count){++$mail_count;return false;};
add_filter('pre_http_request',$http_mock,10,3);add_filter('pre_wp_mail',$mail_mock,10,2);
$private=openssl_pkey_new(array('private_key_bits'=>2048,'private_key_type'=>OPENSSL_KEYTYPE_RSA));
$csr=openssl_csr_new(array('commonName'=>'GIS isolated fixture'),$private,array('digest_alg'=>'sha256'));
$certificate=openssl_csr_sign($csr,null,$private,2,array('digest_alg'=>'sha256'));
openssl_x509_export($certificate,$pem);$certs['test-key']=$pem;
$other_private=openssl_pkey_new(array('private_key_bits'=>2048,'private_key_type'=>OPENSSL_KEYTYPE_RSA));
$created_legacy_table=false;
try{
    update_option($gis::OPTION,array('enabled'=>true,'client_id'=>$client));
    if($gis==='DI_Google_Identity')update_option('di_account_settings',array('registration_enabled'=>true));
    $s=SND_Settings::all();$s['registration_enabled']=true;update_option('snd_settings',$s);SND_Settings::reset();
    delete_transient($gis::CERTS);delete_transient($gis::CERT_TIME);
    wp_set_current_user(0);$_COOKIE['snd_client']=bin2hex(random_bytes(16));
    unset($_SERVER['HTTPS']);
    gis_check(gis_api('/challenge',array())->get_status()===503,'Non-HTTPS requests on a public origin are denied');
    $_SERVER['HTTPS']='on';
    gis_check(gis_api('/challenge',array(), 'null')->get_status()===403,'Opaque browser origins stay rejected after the client referrer fix');

    gis_check(gis_api('/challenge',array(),'https://attacker.invalid')->get_status()===403,'Cross-site challenge denied');
    gis_check(gis_api('/challenge',array(),'')->get_status()===403,'Missing Origin denied');
    gis_check(gis_api('/challenge',array(),null,'text/plain')->get_status()===400,'Non-JSON form denied');
    gis_check(gis_api('/challenge',array('intent'=>'link'))->get_status()===401,'Anonymous linking denied');
    gis_check(gis_api('',array('credential'=>'invalid'))->get_status()===401,'Missing challenge denied');
    $nonce=gis_start();$claims=gis_claims($nonce);$valid=gis_jwt($claims,$private);
    gis_check(!is_wp_error($gis::verify_credential($valid,$nonce)),'Valid RSA signature accepted');
    gis_check($fetch_count===1,'Google certificate fetched once');
    gis_check(!is_wp_error($gis::verify_credential($valid,$nonce))&&$fetch_count===1,'Unexpired signing keys are cached');
    foreach(array('iss'=>'https://accounts.google.com.attacker.invalid','aud'=>'attacker.apps.googleusercontent.com','azp'=>'other-client','exp'=>time()-60,'iat'=>time()+120,'nonce'=>'wrong-nonce','email_verified'=>false,'email'=>'invalid-email','sub'=>'') as $field=>$value){
        $bad=$claims;$bad[$field]=$value;gis_check(is_wp_error($gis::verify_credential(gis_jwt($bad,$private),$nonce)),'Rejected claim '.$field);
    }
    $bad=$claims;$bad['aud']=array($client,'other-client');gis_check(is_wp_error($gis::verify_credential(gis_jwt($bad,$private),$nonce)),'Multi-audience token rejected');
    $bad=$claims;unset($bad['exp']);gis_check(is_wp_error($gis::verify_credential(gis_jwt($bad,$private),$nonce)),'Missing expiration rejected');
    gis_check(is_wp_error($gis::verify_credential(gis_jwt($claims,$other_private),$nonce)),'Forged signature rejected');
    gis_check(is_wp_error($gis::verify_credential(gis_jwt($claims,$private,array('alg'=>'HS256')),$nonce)),'HMAC key-confusion rejected');
    gis_check(is_wp_error($gis::verify_credential(gis_jwt($claims,$private,array('kid'=>'https://attacker.invalid/key')),$nonce)),'Arbitrary key URL rejected');
    gis_check(is_wp_error($gis::verify_credential(array(),$nonce)),'Non-string credential rejected');
    gis_check(is_wp_error($gis::verify_credential(str_repeat('a',12001),$nonce)),'Oversized token rejected');
    gis_check(is_wp_error($gis::verify_credential(gis_jwt($claims,$private,array('kid'=>'unknown-key')),$nonce))&&$fetch_count===1,'Unknown-key refresh flood is limited');
    $certs['rotated-key']=$pem;set_transient($gis::CERT_TIME,time()-61,120);
    gis_check(!is_wp_error($gis::verify_credential(gis_jwt($claims,$private,array('kid'=>'rotated-key')),$nonce))&&$fetch_count===2,'Signing key rotation refreshes trusted Google certificates');
    // A token minted for a previous browser challenge must not work in a new attempt.
    update_option('default_role','administrator');
    $new_nonce=gis_start();gis_check(gis_api('',array('credential'=>$valid))->get_status()===401,'Previous challenge token rejected');
    $claims=gis_claims($new_nonce);$valid=gis_jwt($claims,$private);
    $r=gis_api('',array('credential'=>$valid));gis_check($r->get_status()===200,'Verified new Google user signs in');
    $uid=get_current_user_id();$users[]=$uid;
    gis_check($uid>0&&get_user_meta($uid,$gis::SUBJECT_META,true)===$claims['sub'],'Stable subject linked to user');
    gis_check(get_userdata($uid)->roles===array('subscriber'),'New account has subscriber role only');
    gis_check($mail_count===1,'New account notification emitted once');
    gis_check($r->get_headers()['Cache-Control']==='private, no-store, max-age=0','Session response is never public-cacheable');
    gis_check($r->get_data()['redirect']===($gis==='DI_Google_Identity'?DI_Accounts::url():SND_Site::url('account')),'Redirect fixed to local account page');
    wp_set_current_user(0);gis_check(gis_api('',array('credential'=>$valid))->get_status()===401,'Successful token cannot replay after challenge consumption');
    $nonce=gis_start();$r=gis_api('',array('credential'=>gis_jwt(gis_claims($nonce),$private)));
    gis_check($r->get_status()===200&&get_current_user_id()===$uid&&$mail_count===1,'Returning Google identity reuses account without another notification');
    wp_set_current_user(0);$other=wp_insert_user(array('user_login'=>'gis-existing-'.bin2hex(random_bytes(4)),'user_pass'=>wp_generate_password(40),'user_email'=>'gis-existing@example.invalid','role'=>'administrator'));$users[]=$other;
    $nonce=gis_start();$r=gis_api('',array('credential'=>gis_jwt(gis_claims($nonce,'existing-subject','gis-existing@example.invalid'),$private)));
    gis_check($r->get_status()===409&&$r->get_data()['code']==='snd_google_link_required'&&!get_current_user_id(),'Matching email alone never takes over an existing account');
    wp_set_current_user($other);$nonce=gis_start('link');
    $r=gis_api('',array('credential'=>gis_jwt(gis_claims($nonce,'existing-subject','gis-existing@example.invalid'),$private)));
    gis_check($r->get_status()===200&&$r->get_data()['linked']&&get_user_meta($other,$gis::SUBJECT_META,true)==='existing-subject','Authenticated user explicitly links Google identity');
    $nonce=gis_start('link');$r=gis_api('',array('credential'=>gis_jwt(gis_claims($nonce,'fixture-subject'),$private)));
    gis_check($r->get_status()===409,'Identity owned by another user cannot be linked');
    wp_set_current_user(0);$nonce=gis_start();$s=SND_Settings::all();$s['registration_enabled']=false;if($gis==='DI_Google_Identity')update_option('di_account_settings',array('registration_enabled'=>false));update_option('snd_settings',$s);SND_Settings::reset();
    $r=gis_api('',array('credential'=>gis_jwt(gis_claims($nonce,'closed-signup','closed@example.invalid'),$private)));
    gis_check($r->get_status()===403,'Closed registration enforced');
    $nonce=gis_start();$r=gis_api('',array('credential'=>gis_jwt(gis_claims($nonce,'existing-subject','gis-existing@example.invalid'),$private)));
    gis_check($r->get_status()===200&&get_current_user_id()===$other,'Existing identity can sign in when registration closed');
    wp_set_current_user(0);$nonce=gis_start();$cookie=$_COOKIE['__Host-snd_google_identity'];$key='snd_gis_'.hash_hmac('sha256',$cookie,wp_salt('auth'));
    $lease=SND_Lock::acquire($key.'_lock');$r=gis_api('',array('credential'=>gis_jwt(gis_claims($nonce),$private)));SND_Lock::release($key.'_lock',$lease);
    gis_check($r->get_status()===409,'Concurrent attempt cannot consume a locked challenge');
    $attempt=get_transient($key);$attempt['created']=time()-$gis::CHALLENGE_TTL-1;set_transient($key,$attempt,60);
    gis_check(gis_api('',array('credential'=>gis_jwt(gis_claims($nonce),$private)))->get_status()===401,'Expired challenge rejected');
    // A legacy Nextend subject links to the same WordPress user, without email matching.
    global $wpdb;$table=$wpdb->prefix.'social_users';
    if($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s',$wpdb->esc_like($table)))!==$table){
        $wpdb->query("CREATE TABLE `$table` (ID bigint(20) NOT NULL, type varchar(32) NOT NULL, identifier varchar(255) NOT NULL)");$created_legacy_table=true;
    }
    $legacy=wp_insert_user(array('user_login'=>'gis-legacy-'.bin2hex(random_bytes(4)),'user_pass'=>wp_generate_password(40),'user_email'=>'gis-legacy@example.invalid','role'=>'subscriber'));$users[]=$legacy;
    $wpdb->insert($table,array('ID'=>$legacy,'type'=>'google','identifier'=>'legacy-gis-fixture'));
    $nonce=gis_start();$r=gis_api('',array('credential'=>gis_jwt(gis_claims($nonce,'legacy-gis-fixture','gis-legacy@example.invalid'),$private)));
    gis_check($r->get_status()===200&&get_current_user_id()===$legacy,'Existing Nextend subject preserves the original account');
    gis_check(count($gis::privacy_export('gis-legacy@example.invalid')['data'])===1,'Google identity included in private data export');
    gis_check($gis::privacy_erase('gis-legacy@example.invalid')['items_removed'],'Privacy erasure removes identity');
    gis_check(!get_user_meta($legacy,$gis::SUBJECT_META,true) && !(int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM `$table` WHERE ID=%d AND type='google'",$legacy)),'Privacy erasure removes legacy fallback mapping too');
    wp_set_current_user(0);$nonce=gis_start();
    $deny=static function($user){return new WP_Error('fixture-policy','Test denial');};add_filter('wp_authenticate_user',$deny);
    $r=gis_api('',array('credential'=>gis_jwt(gis_claims($nonce),$private)));remove_filter('wp_authenticate_user',$deny);
    gis_check($r->get_status()===403&&!get_current_user_id(),'WordPress account login policy can reject social sign-in');
    $cfg=$gis::settings();$cfg['enabled']=false;update_option($gis::OPTION,$cfg);
    gis_check(gis_api('/challenge',array())->get_status()===503,'Feature switch disables public endpoints');
    $captured=ob_get_clean();
    if($captured){fwrite(STDERR,"Unexpected output during security tests.\n");exit(1);}
    echo 'PASS '.$checks.' '.$gis." Google Identity security/account assertions (locally generated RSA fixtures; no real Google login).\n";
}finally{
    remove_filter('pre_http_request',$http_mock,10);remove_filter('pre_wp_mail',$mail_mock,10);
    wp_set_current_user(0);foreach($users as $id){if($id){wp_delete_user($id);}}
    if(isset($table)){$wpdb->delete($table,array('identifier'=>'legacy-gis-fixture'));if($created_legacy_table){$wpdb->query("DROP TABLE `$table`");}}
    foreach($saved as $key=>$value){
        if(strpos($key,'snd_gis_')===0){if($value===false){delete_transient($key);}else{set_transient($key,$value,300);}}
        elseif($value===null){delete_option($key);}else{update_option($key,$value);}
    }
    SND_Settings::reset();$_COOKIE=$original_cookies;wp_set_current_user($original_user);
    remove_filter('pre_option_home',$fixture_home);
    if($original_https===null){unset($_SERVER['HTTPS']);}else{$_SERVER['HTTPS']=$original_https;}
}
