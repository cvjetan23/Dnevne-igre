<?php
$_SERVER['REQUEST_URI']='/';$_SERVER['REQUEST_METHOD']='GET';$_SERVER['SERVER_PROTOCOL']='HTTP/1.1';
$root=getenv('WP_ROOT');if(!$root||!is_file($root.'/wp-load.php'))exit(1);require $root.'/wp-load.php';if(!in_array(wp_get_environment_type(),array('local','development'),true))exit(1);
require_once ABSPATH.'wp-admin/includes/plugin.php';$checks=0;
function pk_check($condition,$label){global $checks;$checks++;if(!$condition)throw new RuntimeException($label);}
function pk_guest(){wp_set_current_user(0);$raw=bin2hex(random_bytes(24));$_COOKIE['pk_player']=$raw.'.'.hash_hmac('sha256','pk:cookie:'.$raw,wp_salt('auth'));return PK_Store::actor();}
function pk_call($route,$method='GET',$body=null){$parts=explode('?',$route,2);$r=new WP_REST_Request($method,'/pod-kljucem/v1/'.$parts[0]);if(isset($parts[1])){parse_str($parts[1],$query);$r->set_query_params($query);}$origin=home_url();$_SERVER['HTTP_ORIGIN']=$origin;$r->set_header('X-PK-Token',PK_Store::token());if(is_user_logged_in())$r->set_header('X-WP-Nonce',wp_create_nonce('wp_rest'));if($body!==null){$r->set_header('Content-Type','application/json');$r->set_body(wp_json_encode($body));}return rest_do_request($r);}
function pk_cmd($r,$command,$extra=array()) {return array_merge(array('id'=>$r['id'],'revision'=>$r['revision'],'requestId'=>bin2hex(random_bytes(16)),'command'=>$command),$extra);}
$oldStatus=get_option('dnevne_igrice_native_game_status_'.PK_SLUG);$day=PK_Store::today();$table=PK_Content::table('rounds');global $wpdb;$schedule=PK_Content::table('schedule');$oldSchedule=$wpdb->get_row($wpdb->prepare("SELECT * FROM $schedule WHERE day_key=%s",$day),ARRAY_A);$ids=array();$user=0;
try{
 update_option('dnevne_igrice_native_game_status_'.PK_SLUG,'inactive',false);$actor=pk_guest();pk_check(pk_call('bootstrap')->get_status()===404,'Inactive API forbidden');
 update_option('dnevne_igrice_native_game_status_'.PK_SLUG,'test',false);pk_check(pk_call('bootstrap')->get_status()===404,'Test API forbidden to guest');
 update_option('dnevne_igrice_native_game_status_'.PK_SLUG,'active',false);
 $unified_before = DI_Game_Analytics::report(1, PK_SLUG)[PK_SLUG] ?? array();
 $p=PK_Content::get('prvi-kljuc',1);$key=$wpdb->get_var('SELECT puzzle_key FROM '.PK_Content::table('puzzles')." WHERE puzzle_id='prvi-kljuc' AND revision=1");$wpdb->replace($schedule,array('day_key'=>$day,'puzzle_key'=>$key,'fallback'=>0));
 $page=pk_page();pk_install();pk_check(pk_page()===$page,'Reinstall preserves page');pk_check(pk_active(),'Reinstall preserves status');pk_check(count(PK_Content::all())>=13&&count(PK_Content::all(true))>=3,'Thirteen daily puzzles and three exercises');
 pk_check(PK_Content::day($day)['version'] === 1,'Upgrade retains a locked schedule entry');
 $boot=pk_call('bootstrap');pk_check($boot->get_data()['preview']['status']==='not_started','Read-only scene preview');pk_check(!isset($boot->get_data()['preview']['parts'][0]['tool'],$boot->get_data()['preview']['parts'][0]['actions']),'Preview does not leak rules');pk_check(pk_call('bootstrap?preview=bad')->get_status()===403,'Guest cannot request admin preview');pk_check($boot->get_status()===200,'Bootstrap');pk_check(!PK_Store::native($actor,$day),'Loading not a round start');
 $start=pk_call('start','POST',array('mode'=>'daily'));pk_check($start->get_status()===200,'Start');$r=$start->get_data();$ids[]=$r['id'];$r0=$r;
 pk_check(pk_call('start','POST',array('mode'=>'daily'))->get_data()['id']===$r['id'],'Start idempotent');pk_check(!isset($r['win'],$r['solution'],$r['snapshot']),'Private rules hidden');pk_check(count($r['parts'])===2,'Hidden pin absent');
 pk_check((DI_Game_Analytics::report(1, PK_SLUG)[PK_SLUG] ?? array()) === $unified_before, 'Opening the box scene and initializing the round do not count a first move');
 $blocked=pk_call('action','POST',pk_cmd($r,'move',array('part'=>'lid','target'=>1)));pk_check($blocked->get_status()===422,'Blocked move');pk_check(PK_Store::view(PK_Store::row($r['id']))['moves']===0,'Blocked not counted');
 $cmd=pk_cmd($r,'move',array('part'=>'slide','target'=>1));$reply=pk_call('action','POST',$cmd);pk_check($reply->get_status()===200,'Valid move');$r=$reply->get_data();pk_check(count($r['parts'])===3,'Hidden pin revealed');pk_check(pk_call('action','POST',$cmd)->get_data()===$r,'Receipt replay exact');
 pk_check(pk_call('action','POST',pk_cmd($r0,'heartbeat'))->get_status()===409,'Stale second tab');
 $reuse=$cmd;$reuse['target']=0;pk_check(pk_call('action','POST',$reuse)->get_status()===409,'Request ID misuse');
 $r=pk_call('action','POST',pk_cmd($r,'undo'))->get_data();pk_check($r['moves']===2,'Undo adds move');
 $reset=pk_cmd($r,'reset');$r=pk_call('action','POST',$reset)->get_data();pk_check($r['moves']===2&&$r['resets']===1,'Reset keeps moves');pk_check(pk_call('action','POST',$reset)->get_data()['resets']===1,'Reset idempotent');
 for($i=0;$i<3;$i++){$h=pk_cmd($r,'hint');$r=pk_call('action','POST',$h)->get_data();pk_check(count($r['hints'])===$i+1,'Hint granted');pk_check(pk_call('action','POST',$h)->get_data()===$r,'Hint replay free');}
 pk_check(pk_call('action','POST',pk_cmd($r,'hint'))->get_status()===422,'Only3hint reveals');
 $path=PK_Engine::solve($p);foreach($path as $a){foreach($p['parts'] as $m)if($m['id']===$a['part'])foreach($m['actions'] as $v)if($v['id']===$a['action'])$target=$v['to'];$finishCmd=pk_cmd($r,'move',array('part'=>$a['part'],'target'=>$target));$reply=pk_call('action','POST',$finishCmd);pk_check($reply->get_status()===200,'Solution transition');$r=$reply->get_data();}
 pk_check($r['status']==='completed'&&$r['score']===65,'Server score');pk_check(pk_call('action','POST',$finishCmd)->get_data()===$r,'Completed replay');pk_check(pk_call('action','POST',pk_cmd($r,'reset'))->get_status()===409,'Official result locked');

 $statsView=pk_call('bootstrap')->get_data();pk_check($statsView['statistics']['count']>=1,'Shared histogram uses confirmed results');
 $older=PK_Store::row($r['id']);$yesterday=(new DateTimeImmutable($day))->modify('-1 day')->format('Y-m-d');$wpdb->update($table,array('day_key'=>$yesterday),array('round_id'=>$r['id']));pk_check(pk_call('action','POST',$finishCmd)->get_data()===$r,'Confirmed receipt survives day change');$wpdb->update($table,array('day_key'=>$day),array('round_id'=>$r['id']));
 $guestCookie=$_COOKIE['pk_player'];$firstActor=$actor;$first=$r;
 $actor2=pk_guest();$second=pk_call('start','POST',array('mode'=>'daily'))->get_data();$ids[]=$second['id'];pk_check(pk_call('state?id='.$first['id'])->get_status()===404,'Other guest cannot read round');
 for($i=0;$i<2;$i++){pk_call('start','POST',array('mode'=>'daily'));pk_call('state?id='.$second['id']);}
 $keys=array_map(static function($id)use($day){return DI_Game_Stats::round_key(PK_SLUG,$id,$day);},$ids);$stats=$wpdb->get_row($wpdb->prepare('SELECT COUNT(*) started,SUM(finished) finished FROM '.DI_Game_Stats::table().' WHERE game_key=%s AND round_key IN (%s,%s)',PK_SLUG,$keys[0],$keys[1]),ARRAY_A);
 pk_check((int)$stats['started']===2&&(int)$stats['finished']===1,'Exact central analytics2starts1finish50percent');
 $user=wp_create_user('pk-'.bin2hex(random_bytes(6)),wp_generate_password(32),'pk-'.bin2hex(random_bytes(4)).'@example.invalid');$_COOKIE['pk_player']=$guestCookie;wp_set_current_user($user);DI_Players::sync();$account=DI_Players::row($user,PK_SLUG,$day);pk_check($account&&$account['identity_key']===$firstActor&&(int)$account['points']===65,'Guest login immediately transfers result');pk_check(pk_call('start','POST',array('mode'=>'daily'))->get_data()['id']===$first['id'],'Login cannot create second official round');
 $practice=pk_call('start','POST',array('mode'=>'practice','puzzle'=>'vezba-prvi-kljuc'))->get_data();$ids[]=$practice['id'];pk_check(strpos($practice['scope'],'practice')===0,'Practice separate');

 // Version2 uses real tools; rejected tools never change the round or its receipt.
 $work=pk_call('start','POST',array('mode'=>'practice','puzzle'=>'vezba-skriveni-mehanizam'))->get_data();$ids[]=$work['id'];pk_check($work['puzzleVersion']===5&&$work['construction']['enclosure']==='concealed','Latest workshop enclosure');
 $wrong=pk_cmd($work,'move',array('part'=>'screw','target'=>1,'tool'=>'hand'));$reply=pk_call('action','POST',$wrong);pk_check($reply->get_status()===422&&$reply->get_data()['code']==='pk_tool','Wrong tool rejected by REST');
 pk_check(pk_call('state?id='.$work['id'])->get_data()===$work,'Wrong tool leaves full state unchanged');
 pk_check(pk_call('action','POST',pk_cmd($work,'move',array('part'=>'screw','target'=>1,'tool'=>'magic')))->get_status()===400,'Unknown tool rejected');
 $valid=pk_cmd($work,'move',array('part'=>'screw','target'=>1,'tool'=>'screwdriver'));$work=pk_call('action','POST',$valid)->get_data();pk_check($work['moves']===1,'Correct tool counts one move');pk_check(pk_call('action','POST',$valid)->get_data()===$work,'Tool move receipt replay');
 $path=PK_Engine::solve(PK_Content::get('vezba-skriveni-mehanizam',$work['puzzleVersion']),json_decode(PK_Store::row($work['id'])['state'],true)['values']);foreach($path as $a){$p=PK_Content::get('vezba-skriveni-mehanizam',$work['puzzleVersion']);foreach($p['parts'] as $m)if($m['id']===$a['part'])foreach($m['actions'] as $v)if($v['id']===$a['action'])$target=$v['to'];$work=pk_call('action','POST',pk_cmd($work,'move',array('part'=>$a['part'],'target'=>$target,'tool'=>$a['tool'])))->get_data();}pk_check($work['status']==='completed'&&$work['score']===100,'Tool puzzle solved through REST');
 $beforeStats=(int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.DI_Game_Stats::table().' WHERE game_key=%s',PK_SLUG));
 $practiceRow=PK_Store::row($practice['id']);PK_Store::sync($practiceRow);pk_check((int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.DI_Game_Stats::table().' WHERE game_key=%s',PK_SLUG))===$beforeStats,'Practice excluded from central analytics');
 $expiredRow=PK_Store::row($second['id']);$wpdb->update($table,array('day_key'=>$yesterday),array('round_id'=>$second['id']));$expiredRow['day_key']=$yesterday;pk_check(PK_Store::view($expiredRow)['status']==='expired','Unfinished daily expires');pk_check(is_wp_error(PK_Store::mutate($expiredRow,pk_cmd($second,'heartbeat'))),'New expired move refused');$wpdb->update($table,array('day_key'=>$day),array('round_id'=>$second['id']));
 $actorBefore=PK_Store::actor();$r=pk_call('state?id='.$first['id'])->get_data();pk_check($r['status']==='completed','Refresh restores completed result');
 $p=PK_Content::get('prvi-kljuc',1);pk_check(is_wp_error(PK_Content::save($p)),'Published configuration immutable');
 // The browser uses this sole ordered path for a multi-part closing animation.
 get_userdata($user)->set_role('administrator');
 wp_set_current_user(0); wp_set_current_user($user);
 $puzzle = PK_Content::get('geometrov-instrument',1);
 $key = $wpdb->get_var('SELECT puzzle_key FROM '.PK_Content::table('puzzles')." WHERE puzzle_id='geometrov-instrument' AND revision=1");
 $response = pk_call('start','POST',array('mode'=>'test','puzzle'=>$key));
 pk_check($response->get_status()===200,'New construction starts from admin');
 $test = $response->get_data(); $ids[] = $test['id'];
 pk_check($test['construction']['assembly']==='workbench-v1'&&strpos($test['scope'],'test-')===0,'Test glides use new profile');
 foreach (PK_Engine::solve($puzzle) as $step) {
     foreach ($puzzle['parts'] as $part) if ($part['id']===$step['part']) {
         foreach ($part['actions'] as $action) if ($action['id']===$step['action']) $target=$action['to'];
     }
     $reply = pk_call('action','POST',pk_cmd($test,'move',array('part'=>$step['part'],'target'=>$target)));
     pk_check($reply->get_status()===200,'New construction move '.$step['part']);
     $test = $reply->get_data();
 }
 pk_check($test['status']==='completed'&&$test['score']===100,'Ten-pose bayonet opening saves completion');
 $closing = pk_cmd($test,'reset');
 $closed = pk_call('action','POST',$closing)->get_data();
 pk_check($closed['status']==='in_progress'&&count($closed['motionPath'])===10,'Reset declares all adjacent detents');
 pk_check($closed['motionPath'][0]['cover']===0&&$closed['motionPath'][0]['carrier']===3,'Lid closes outside sleeve before retraction');
 pk_check(end($closed['motionPath'])===PK_Engine::initial($puzzle),'Closing ends at initial pose');
 pk_check(pk_call('action','POST',$closing)->get_data()===$closed,'Closing animation receipt is idempotent');
 pk_check(!isset(pk_call('state?id='.$test['id'])->get_data()['motionPath']),'No old motion sequence when reading state');
 $unified = DI_Game_Analytics::report(1, PK_SLUG)[PK_SLUG];
 pk_check($unified['started'] - ($unified_before['started'] ?? 0) === 1
     && $unified['finished'] - ($unified_before['finished'] ?? 0) === 1
     && $unified['points'] - ($unified_before['points'] ?? 0) === 65, 'Only the persisted moves and score of the official round enter the unified report');
 $bad=PK_API::permit(new WP_REST_Request('POST','/pod-kljucem/v1/start'));pk_check(is_wp_error($bad),'CSRF refused');
 // DST day boundary is based on the configured IANA zone, not a fixed24h offset.
 foreach(array('2026-03-29'=>23,'2026-10-25'=>25) as $d=>$hours){$a=new DateTimeImmutable($d,new DateTimeZone('Europe/Belgrade'));pk_check(($a->modify('+1 day')->getTimestamp()-$a->getTimestamp())/3600===$hours,'DST'.$d);}
 echo "PASS $checks WordPress/REST checks; analytics2started/1completed/50%.\n";
}finally{
 update_option('dnevne_igrice_native_game_status_'.PK_SLUG,$oldStatus,false);if($oldSchedule)$wpdb->replace($schedule,$oldSchedule);else $wpdb->delete($schedule,array('day_key'=>$day));
 foreach ($ids as $id) {
     $wpdb->delete(PK_Content::table('receipts'), array('round_id'=>$id));
     $wpdb->delete($table, array('round_id'=>$id));
     $wpdb->delete(DI_Game_Stats::table(), array('game_key'=>PK_SLUG, 'round_key'=>DI_Game_Stats::round_key(PK_SLUG, $id, $day)));
     $key = hash_hmac('sha256', 'di-game-play:' . PK_SLUG . ':' . $day . ':' . $id, wp_salt('auth'));
     $wpdb->delete($wpdb->prefix . 'di_game_play', array('game_key'=>PK_SLUG, 'round_key'=>$key));
 }
 if($user){require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($user);}wp_set_current_user(0);
}
