<?php
// Isolated integration: ownership, guest claims, private profiles and authoritative rounds.
ob_start();$root=getenv('WP_ROOT');if(!$root||!is_file($root.'/wp-load.php'))exit(1);
$_SERVER['REQUEST_URI']='/';$_SERVER['REQUEST_METHOD']='GET';$_SERVER['SERVER_PROTOCOL']='HTTP/1.1';require $root.'/wp-load.php';
if(!in_array(wp_get_environment_type(),array('local','development'),true))exit(1);
require_once ABSPATH.'wp-admin/includes/user.php';
$checks=0;$users=array();$actors=array();$old_user=get_current_user_id();$old_cookies=$_COOKIE;$statuses=get_option(DI_Game_Hub::STATUS_OPTION);$old_profile=array();$explicit=array();$google_settings=get_option(DI_Google_Identity::OPTION,null);
function player_check($ok,$message){global $checks;++$checks;if(!$ok)throw new RuntimeException($message);}
function player_cookie($name,$prefix){$id=bin2hex(random_bytes(24));$_COOKIE[$name]=$id.'.'.hash_hmac('sha256',$prefix.$id,wp_salt('auth'));return $id;}
try{
    DI_Accounts::install();OKO_Rounds::install();$pages=get_option('di_account_pages');DI_Accounts::install();player_check($pages===get_option('di_account_pages')&&count($pages)===3,'Shared pages are idempotent and do not replace other pages');
    $active=array();foreach(DI_Game_Hub::games() as $slug=>$game)$active[$slug]='active';update_option(DI_Game_Hub::STATUS_OPTION,$active);foreach(array_keys($active) as $slug){$key=DI_Game_Hub::STATUS_OPTION.'_'.$slug;$explicit[$key]=get_option($key,null);update_option($key,'active');}
    foreach(array('one','two') as $suffix){$id=wp_insert_user(array('user_login'=>'di-test-'.$suffix.'-'.bin2hex(random_bytes(5)),'user_email'=>'di-test-'.bin2hex(random_bytes(5)).'@example.invalid','user_pass'=>wp_generate_password(40),'role'=>'subscriber'));player_check(!is_wp_error($id),'Fixture account created');$users[]=$id;}
    global $wpdb;$day=DI_Players::today();$table=VV_Store::table('players');
    wp_set_current_user(0);player_cookie('vv_player','vv:cookie:');$guest=VV_Game::actor();$actors['vukov-vez'][]=$guest;
    $history=array_map(static function($i){return array($i,$i);},range(0,9));
    $wpdb->insert($table,array('day'=>$day,'actor'=>$guest,'user_id'=>0,'history'=>wp_json_encode($history),'score'=>70,'mistakes'=>6,'started_at'=>gmdate('Y-m-d H:i:s'),'completed_at'=>gmdate('Y-m-d H:i:s')));
    wp_set_current_user($users[0]);$claimed=VV_Game::actor();player_check($claimed===$guest,'Completed guest Vuk round keeps its original actor and tokens');DI_Players::sync();
    $row=DI_Players::row($users[0],'vukov-vez',$day);player_check((int)$row['points']===70,'Guest result appears on account immediately');
    DI_Players::record('vukov-vez',$claimed,$day,10,10,100);player_check((int)DI_Players::row($users[0],'vukov-vez',$day)['points']===70,'First completed score cannot be replaced by a better score');
    DI_Players::sync();player_check((int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.DI_Players::table().' WHERE user_id=%d AND game_key=%s AND played_on=%s',$users[0],'vukov-vez',$day))===1,'Repeated sync cannot duplicate a result');
    wp_set_current_user($users[1]);$second=VV_Game::actor();player_check($second!==$guest,'Same guest browser cannot claim another account result');
    $_COOKIE=array();wp_set_current_user($users[0]);player_check(VV_Game::actor()===$guest,'Another device resumes the account original actor');
    wp_set_current_user(0);player_check(DI_Players::identity('vukov-vez',$guest)==='','An expired login cannot expose a claimed guest round');
    player_cookie('tk_player','trag-krune:cookie:');$tkguest=TK_Daily::browser();$actors['trag-krune'][]=$tkguest;
    $wpdb->insert($wpdb->prefix.'tk_rounds',array('day_key'=>$day,'identity_key'=>$tkguest,'question_no'=>1,'answers'=>'[0]','hint_mask'=>1,'revision'=>1));
    wp_set_current_user($users[0]);TK_Daily::sync_account();$tkrow=DI_Players::row($users[0],'trag-krune',$day);player_check($tkrow['identity_key']===$tkguest&&(int)$tkrow['progress']===1,'Kruna guest progress and used hint transfer without replay');
    $_COOKIE=array();player_check(TK_Daily::browser()===$tkguest,'Kruna resumes on another device');
    wp_set_current_user($users[1]);player_check(TK_Daily::browser()!==$tkguest,'Kruna isolates accounts');
    // Oko persists each first answer and rejects answer changes and skipped questions.
    $_COOKIE=array();wp_set_current_user($users[0]);$actor=OKO_Rounds::identity(true);$actors['oko-kustosa'][]=$actor;$round=OKO_Game::round(OKO_Game::today());
    $r=new WP_REST_Request('POST','/oko-kustosa/v1/odgovor');$r->set_param('day',$day);$r->set_param('step',1);$r->set_param('guess',$round['questions'][1]['options'][0]['value']);
    player_check(is_wp_error(OKO_Rounds::answer($r)),'Oko rejects skipping the first question');
    $r->set_param('step',0);$r->set_param('guess',$round['questions'][0]['options'][0]['value']);$first=OKO_Rounds::answer($r);player_check(!is_wp_error($first),'Oko stores the first answer');
    $same=OKO_Rounds::answer($r);player_check(!is_wp_error($same)&&$same->get_data()===$first->get_data(),'Oko retry after a lost response is idempotent');
    $r->set_param('guess',$round['questions'][0]['options'][1]['value']);player_check(is_wp_error(OKO_Rounds::answer($r)),'Oko rejects changing an answered question');
    $_COOKIE=array();player_check(OKO_Rounds::identity()===$actor,'Oko identity persists across devices');$saved=OKO_Rounds::row($actor,$day);player_check(count(json_decode($saved['answers'],true))===1,'Oko server progress persists');
    for($step=1;$step<4;$step++){$r->set_param('step',$step);$r->set_param('guess',$step===2?$round['expected'][2]:$round['questions'][$step]['options'][0]['value']);player_check(!is_wp_error(OKO_Rounds::answer($r)),'Oko answer stored in sequence '.$step);}
    $saved=OKO_Rounds::row($actor,$day);$r->set_param('answers',json_decode($saved['answers'],true));$result=OKO_Rounds::answer($r);player_check(is_array($result)&&isset($result['score']),'Oko returns its confirmed completed score');
    player_check((int)DI_Players::row($users[0],'oko-kustosa',$day)['points']===$result['score'],'Oko ranking uses the server confirmed score');
    $r->set_param('answers',array(0,0,1800,0));player_check(is_wp_error(OKO_Rounds::answer($r)),'Oko rejects a forged final answers array');
    wp_set_current_user($users[1]);$other=OKO_Rounds::identity();player_check($other!==$actor&&OKO_Rounds::row($other,$day)===null,'Oko never restores another account local progress');
    // Native private history is not based on expiring analytics rows.
    wp_set_current_user($users[0]);$before=DI_Players::history($users[0]);player_check(count($before)===2,'One private result per finished native game');
    update_user_meta($users[0],'di_player_profile',array('alias'=>'Privatni Igrač','hidden'=>true));$board=DI_Players::ranking('vukov-vez');player_check(!array_filter($board['rows'],static function($row){return $row['nickname']==='Privatni Igrač';}),'Hidden nickname excluded from public ranking');
    update_user_meta($users[0],'di_player_profile',array('alias'=>'Prvi Igrač','hidden'=>false));
    wp_set_current_user($users[1]);$second=DI_Players::identity('vukov-vez');DI_Players::record('vukov-vez',$second,$day,10,10,70);update_user_meta($users[1],'di_player_profile',array('alias'=>'Drugi Igrač','hidden'=>false));
    $board=DI_Players::ranking('vukov-vez');$ours=array_values(array_filter($board['rows'],static function($row){return in_array($row['nickname'],array('Prvi Igrač','Drugi Igrač'),true);}));player_check(count($ours)===2&&$ours[0]['rank']===$ours[1]['rank'],'Equal points share their ranking position');
    player_check(!isset($ours[0]['user_id'],$ours[0]['email']),'Public ranking contains no account identifiers or emails');
    player_check(DI_Players::clean_alias('<b>Dobro ime</b>')==='Dobro ime'&&DI_Players::clean_alias('email@example.invalid')==='','Nicknames are plain text and cannot be email addresses');
    $catalogue=dnevne_igrice_games();$valid=(string)$catalogue[0]['id'];$favorites=DI_Players::save_favorites($users[1],array($valid,$valid,'not-a-game',array()));player_check($favorites===array($valid),'Favorites accept only known games and deduplicate');
    player_check(DI_Players::favorites($users[0])===array(),'Favorites stay private to their owner');
    wp_set_current_user($users[0]);$GLOBALS['wp_query']=new WP_Query(array('page_id'=>get_option('di_account_pages')['day']));$GLOBALS['wp_the_query']=$GLOBALS['wp_query'];$_GET['user_id']=$users[1];
    ob_start();DI_Player_Views::content();$html=ob_get_clean();player_check(strpos($html,'Zdravo, Prvi Igrač.')!==false&&strpos($html,'Zdravo, Drugi Igrač.')===false,'Profile ignores another user ID in the URL');unset($_GET['user_id']);
    player_check(strpos($html,'<h1>Moj nalog')!==false && strpos($html,'Privatni nalog')===false && strpos($html,'Tvoje istraživanje Srbije')===false,'Account uses the new title without removed sections');
    $dom=new DOMDocument();@$dom->loadHTML('<?xml encoding="UTF-8">'.$html);$xp=new DOMXPath($dom);
    player_check($xp->query('//header[contains(@class,"di-player-greeting")]/following-sibling::*[1][@id="di-profile-settings"]')->length===1,'Settings immediately follow the account greeting');
    for($n=1;$n<=12;$n++)$wpdb->insert(DI_Players::table(),array('user_id'=>$users[0],'game_key'=>'vukov-vez','played_on'=>(new DateTimeImmutable($day))->modify('-'.$n.' days')->format('Y-m-d'),'identity_key'=>hash('sha256','history-fixture-'.$users[0].'-'.$n),'progress'=>5,'total'=>5,'points'=>50,'completed_at'=>gmdate('Y-m-d H:i:s')));
    $_GET['igra']='vukov-vez';$_GET['istorija']=1;ob_start();DI_Player_Views::content();$first_page=ob_get_clean();
    $dom=new DOMDocument();@$dom->loadHTML($first_page);$xp=new DOMXPath($dom);$first_dates=array();foreach($xp->query('//section[@aria-labelledby="di-history-title"]//tbody/tr/td[1]')as $node)$first_dates[]=$node->textContent;
    player_check(count($first_dates)===10&&strpos($first_page,'Starije →')!==false,'History shows ten rows and the next-page control');
    $_GET['istorija']=2;ob_start();DI_Player_Views::content();$second_page=ob_get_clean();$dom=new DOMDocument();@$dom->loadHTML($second_page);$xp=new DOMXPath($dom);$second_dates=array();foreach($xp->query('//section[@aria-labelledby="di-history-title"]//tbody/tr/td[1]')as $node)$second_dates[]=$node->textContent;
    player_check(count($second_dates)===3&&!array_intersect($first_dates,$second_dates)&&strpos($second_page,'Starije →')===false,'Filtered last history page has no duplicates or unnecessary next control');unset($_GET['igra'],$_GET['istorija']);
    player_check(!is_wp_error(DI_Google_Identity::settings())&&DI_Google_Identity::OPTION===SND_Google_Identity::OPTION,'Google settings remain compatible with existing accounts');
    $rank_table=SND_Ranking::table();$migration_day=(new DateTimeImmutable($day))->modify('-1 day')->format('Y-m-d');$migration_game=bin2hex(random_bytes(16));
    $wpdb->insert($rank_table,array('slot_key'=>hash('sha256',$migration_game),'game_id'=>$migration_game,'user_id'=>$users[1],'kind'=>'district','mode'=>'daily','season'=>SND_Scoring::rules()['season'],'played_on'=>$migration_day,'points'=>55,'territory_points'=>25,'quiz_points'=>30,'penalty'=>0,'hidden'=>0,'policy'=>'{}','completed_at'=>gmdate('Y-m-d H:i:s')));
    DI_Players::migrate_geography_batch();$migrated=DI_Players::row($users[1],'srbija-okruzi',$migration_day);player_check($migrated&&(int)$migrated['points']===55,'Confirmed historical Serbia results migrate without signing in as their owner');
    $exporters=apply_filters('wp_privacy_personal_data_exporters',array());$export=$exporters['di-players']['callback'](get_userdata($users[0])->user_email);player_check(count($export['data'])>=3&&$export['done'],'Private WordPress export includes profile and owned results');
    $erasers=apply_filters('wp_privacy_personal_data_erasers',array());$erased=$erasers['di-players']['callback'](get_userdata($users[0])->user_email);player_check($erased['items_removed']&&DI_Players::history($users[0])===array(),'Privacy erasure removes owned history');
    player_check(DI_Players::native('vukov-vez',$guest,$day)===null&&DI_Players::native('oko-kustosa',$actor,$day)===null,'Erased source rounds cannot restore private data');
    player_check((int)DI_Players::row($users[1],'vukov-vez',$day)['points']===70,'Erasing one account keeps the other account intact');
    update_option(DI_Google_Identity::OPTION,array('enabled'=>true,'client_id'=>'1234567890-localtest.apps.googleusercontent.com'));ob_start();DI_Google_Identity::render();$google_html=ob_get_clean();$dom=new DOMDocument();@$dom->loadHTML($google_html);$xpath=new DOMXPath($dom);$node=$xpath->query('//*[@data-config]')->item(0);$google_config=$node?json_decode($node->getAttribute('data-config'),true):array();player_check(strpos(urldecode($google_config['loginUrl']??''),'dnevne-igre/v1/google-identity')!==false,'Shared Google widget uses the independent portal endpoint');
    $GLOBALS['wp_query']=new WP_Query(array('page_id'=>get_option('snd_pages')['river']));$GLOBALS['wp_the_query']=$GLOBALS['wp_query'];ob_start();SND_Site::header();$river_header=html_entity_decode(ob_get_clean());player_check(strpos($river_header,DI_Accounts::url('ranking'))!==false&&strpos($river_header,'igra=srbija-reke')!==false,'Serbia menu opens the same per-game daily leaderboard as the shared header');
    $output=ob_get_clean();if($output)throw new RuntimeException('Unexpected output in player checks: '.substr($output,0,300));
    echo 'PASS '.$checks." shared player ownership, privacy, ranking and authoritative round checks.\n";
}finally{
    wp_set_current_user(0);foreach($users as $id)if($id)wp_delete_user($id);
    foreach($actors as $game=>$list)foreach($list as $actor){$t=$wpdb->prefix.($game==='vukov-vez'?'vv_players':($game==='trag-krune'?'tk_rounds':'oko_rounds'));$wpdb->delete($t,array($game==='vukov-vez'?'actor':'identity_key'=>$actor));}
    if($google_settings===null)delete_option(DI_Google_Identity::OPTION);else update_option(DI_Google_Identity::OPTION,$google_settings);
    foreach($explicit as $key=>$value){if($value===null)delete_option($key);else update_option($key,$value);}
    update_option(DI_Game_Hub::STATUS_OPTION,$statuses);$_COOKIE=$old_cookies;wp_set_current_user($old_user);
}
