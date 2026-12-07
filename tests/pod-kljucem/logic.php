<?php
define('ABSPATH', '/');
require dirname(__DIR__,2).'/plugins/pod-kljucem/includes/engine.php';
$checks=0;$vectors=array();function pk_assert($v,$m){global $checks;$checks++;if(!$v)throw new RuntimeException($m);}
foreach(glob(dirname(__DIR__,2).'/plugins/pod-kljucem/data/*.php') as $f){$p=PK_Engine::validate(require $f);$s=PK_Engine::initial($p);$path=PK_Engine::solve($p);pk_assert(count($path)===$p['optimal'],'Optimal path');$events=array();foreach($path as $a){$events[]=array('state'=>$s,'action'=>$a,'result'=>PK_Engine::apply($p,$s,$a['part'],$a['action'],$a['tool']??'hand'));$s=PK_Engine::apply($p,$s,$a['part'],$a['action'],$a['tool']??'hand');}pk_assert(PK_Engine::won($p,$s),'Won '.$p['id']);$vectors[]=array('puzzle'=>$p,'events'=>$events);}
$p=require dirname(__DIR__,2).'/plugins/pod-kljucem/data/prvi-kljuc.php';try{PK_Engine::apply($p,PK_Engine::initial($p),'lid','to-1-from-0');pk_assert(false,'Blocked lid');}catch(InvalidArgumentException $e){pk_assert(true,'Blocked');}
$bad=$p;$bad['parts'][0]['actions'][0]['requires']=array('missing'=>1);try{PK_Engine::validate($bad);pk_assert(false,'Unknown ref');}catch(InvalidArgumentException $e){pk_assert(true,'Unknown ref');}
$bad=$p;$bad['win']=array('lid'=>9);try{PK_Engine::validate($bad);pk_assert(false,'Impossible win');}catch(InvalidArgumentException $e){pk_assert(true,'Impossible win');}
foreach(array(array(3,3,0,0,100),array(5,3,0,0,100),array(6,3,0,0,98),array(3,3,1,0,95),array(3,3,2,0,85),array(3,3,3,0,70),array(3,3,0,1,95),array(100,3,3,5,10)) as $v){pk_assert(PK_Engine::score(...array_slice($v,0,4))===$v[4],'Score');}

// One action may update coupled parts; alternative independent order remains valid.
$multi=$p;$multi['parts'][0]['actions'][0]['effects']=array('pin'=>1);$multi=PK_Engine::validate($multi);$next=PK_Engine::apply($multi,PK_Engine::initial($multi),'slide','to-1-from-0');pk_assert($next['pin']===1,'Coupled mechanism');pk_assert($multi['optimal']===2,'Coupled action counts as one move');
$alternative=$p;$alternative['parts'][1]['reveal']=array();$alternative['parts'][1]['actions'][0]['requires']=array();$alternative['win']=array('slide'=>1,'pin'=>1,'lid'=>1);$alternative=PK_Engine::validate($alternative);$s=PK_Engine::initial($alternative);foreach(array('pin','slide','lid') as $part)$s=PK_Engine::apply($alternative,$s,$part,'to-1-from-0');pk_assert(PK_Engine::won($alternative,$s),'Alternative valid order');

foreach(array($multi,$alternative) as $extra){$state=PK_Engine::initial($extra);$events=array();foreach(PK_Engine::solve($extra) as $action){$next=PK_Engine::apply($extra,$state,$action['part'],$action['action'],$action['tool']??'hand');$events[]=array('state'=>$state,'action'=>$action,'result'=>$next);$state=$next;}$vectors[]=array('puzzle'=>$extra,'events'=>$events);}
// Tools are enforced by the same rules as the solver, including old snapshots.
$toolPuzzle=PK_Engine::validate(require dirname(__DIR__,2).'/plugins/pod-kljucem/data/vezba-skriveni-mehanizam-v2.php');
$initial=PK_Engine::initial($toolPuzzle);
foreach(array('hand','hammer','scissors') as $tool){try{PK_Engine::apply($toolPuzzle,$initial,'screw','to-1-from-0',$tool);pk_assert(false,'Wrong tool rejected');}catch(InvalidArgumentException $e){pk_assert($e->getMessage()==='tool','Wrong tool error');}}
pk_assert(PK_Engine::apply($toolPuzzle,$initial,'screw','to-1-from-0','screwdriver')['screw']===1,'Screwdriver turns screw');
pk_assert(PK_Engine::apply($toolPuzzle,$initial,'cord','to-1-from-0','scissors')['cord']===1,'Scissors cut cord');
$override=$toolPuzzle;$override['parts'][0]['tool']='hammer';$override['parts'][0]['actions'][0]['tool']='hand';pk_assert(PK_Engine::tool($override['parts'][0],$override['parts'][0]['actions'][0])==='hand','Action overrides part and appearance');
foreach(array('tool','appearance') as $field){$bad=$toolPuzzle;$bad['parts'][0][$field]='unknown';try{PK_Engine::validate($bad);pk_assert(false,'Unknown workshop enum');}catch(InvalidArgumentException $e){pk_assert(true,'Unknown workshop enum');}}
$bad=$toolPuzzle;$bad['parts'][0]['appearance']='cord';try{PK_Engine::validate($bad);pk_assert(false,'Mismatched appearance');}catch(InvalidArgumentException $e){pk_assert(true,'Mismatched appearance');}
foreach ($vectors as &$vector) {
    $puzzle = $vector['puzzle'];
    if (($puzzle['construction']['assembly'] ?? '') !== 'linked-v1' || ($puzzle['construction']['enclosure'] ?? '') !== 'concealed') continue;
    $steps = $vector['events'];
    $closing = PK_Engine::reset_path($puzzle, end($steps)['result']);
    pk_assert($closing === array_reverse(array_column($steps, 'state')), $puzzle['id'].' resets through the same detents in reverse');
    $vector['closing'] = $closing;
}
unset($vector);
if(in_array('--vectors',$argv,true))echo json_encode($vectors);else echo "PASS $checks puzzle logic checks\n";
