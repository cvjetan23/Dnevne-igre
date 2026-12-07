<?php
// Exhaustive small-state checks for the authored physical constructions, without WordPress.
define('ABSPATH','/');require dirname(__DIR__,2).'/plugins/pod-kljucem/includes/engine.php';
$checks=0;function craft_assert($ok,$label){global $checks;$checks++;if(!$ok)throw new RuntimeException($label);}
$shapes=array();$statesChecked=0;
foreach(glob(dirname(__DIR__,2).'/plugins/pod-kljucem/data/*-v[34].php') as $file){
 $p=PK_Engine::validate(require $file);$shapes[]=$p['construction']['shape'];$initial=PK_Engine::initial($p);$queue=array($initial);$seen=array(PK_Engine::key($initial)=>true);$reverse=array();$wins=array();
 for($i=0;$i<count($queue);$i++){$s=$queue[$i];$key=PK_Engine::key($s);$statesChecked++;craft_assert(PK_Engine::valid_state($p,$s),'Valid reachable configuration');if(PK_Engine::won($p,$s)){$wins[]=$key;continue;}
  foreach(PK_Engine::actions($p,$s) as $a){$next=PK_Engine::apply($p,$s,$a['part'],$a['action'],$a['tool']);$nk=PK_Engine::key($next);$reverse[$nk][]=$key;if(!isset($seen[$nk])){$seen[$nk]=true;$queue[]=$next;}}
 }
 $canWin=array_fill_keys($wins,true);for($i=0;$i<count($wins);$i++)foreach($reverse[$wins[$i]]??array() as $prev)if(!isset($canWin[$prev])){$canWin[$prev]=true;$wins[]=$prev;}
 craft_assert(count($canWin)===count($seen),'No trapped reachable states: '.$p['id']);
}
craft_assert(count(array_unique($shapes))===10,'Ten different construction families');
$p=PK_Engine::validate(require dirname(__DIR__,2).'/plugins/pod-kljucem/data/tajna-casovnicara-v3.php');$s=PK_Engine::initial($p);$next=PK_Engine::apply($p,$s,'gear','0-to-1');craft_assert($next['gear']===1&&$next['rack']===1,'One gear action moves the meshed rack');
try{PK_Engine::apply($p,$s,'rack','0-to-1');craft_assert(false,'Rack cannot detach from gear');}catch(InvalidArgumentException $e){craft_assert($e->getMessage()==='blocked','Meshed rack resists independent motion');}
$p=PK_Engine::validate(require dirname(__DIR__,2).'/plugins/pod-kljucem/data/drveni-lavirint-v3.php');$s=PK_Engine::initial($p);$s=PK_Engine::apply($p,$s,'maze-x','0-to-1');try{PK_Engine::apply($p,$s,'maze-x','1-to-2');craft_assert(false,'Solid maze wall');}catch(InvalidArgumentException $e){craft_assert(true,'Follower cannot cross a solid maze wall');}
foreach(array('bad-part','bad-motion','bad-cell','bad-initial') as $case){$bad=$p;if($case==='bad-part')$bad['channels'][0]['parts'][0]='missing';elseif($case==='bad-motion')$bad['parts'][0]['visual']['motion']['travel']=INF;elseif($case==='bad-cell')$bad['channels'][0]['cells'][0][0]=7;else $bad['parts'][0]['initial']=2;try{PK_Engine::validate($bad);craft_assert(false,'Reject '.$case);}catch(InvalidArgumentException $e){craft_assert(true,'Reject '.$case);}}
echo "PASS $checks mechanical checks across $statesChecked reachable states; no softlocks in revision 3 and 4 constructions.\n";
