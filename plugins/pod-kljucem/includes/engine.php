<?php
/** Pure finite-state rules. No WordPress, rendering or client clocks. */
final class PK_Engine {
    const TOOLS = array('hand','screwdriver','scissors','hammer');
    const APPEARANCES = array('mechanism','screw','cord','peg','panel','gear','rack','bolt','drawer','door','iris','ring','cap','wheel');
    const TOOL_BY_APPEARANCE = array('screw'=>'screwdriver','cord'=>'scissors','peg'=>'hammer');
    public static function tool(array $part,array $action): string {return $action['tool']??$part['tool']??self::TOOL_BY_APPEARANCE[$part['appearance']??'']??'hand';}
    const TYPES = array('slider','rotator','button','lever','hinge','removable','lock');
    const WORKBENCH = array(
        'typecase' => 'slovoslagaceva-kaseta',
        'signalbox' => 'signalna-skrinja',
        'survey-case' => 'geometrov-instrument',
        'rail-block' => 'kolosecni-blok',
        'covered-rail-block' => 'kolosecni-blok',
        'gauge-clamp' => 'merna-stega',
        'film-magazine' => 'filmski-magazin',
    );
    public static function initial(array $p): array { $s=array(); foreach($p['parts'] as $part)$s[$part['id']]=$part['initial']; return $s; }
    public static function matches(array $conditions,array $s): bool {
        foreach($conditions as $id=>$value) if(!array_key_exists($id,$s)||$s[$id]!==$value)return false;
        return true;
    }
    public static function visible(array $part,array $s): bool {return self::matches($part['reveal']??array(),$s);}
    /** Physical interlocks apply to the resulting state, including coupled effects. */
    public static function valid_state(array $p,array $s): bool {
        foreach($p['interlocks']??array() as $rule)if(self::matches($rule['when'],$s)&&!self::matches($rule['requires'],$s))return false;
        foreach($p['channels']??array() as $channel){$cell=array();foreach($channel['parts'] as $id)$cell[]=$s[$id];if(!in_array($cell,$channel['cells'],true))return false;}
        return true;
    }
    public static function actions(array $p,array $s): array {
        $out=array();foreach($p['parts'] as $part) {
            if(!self::visible($part,$s))continue;
            foreach($part['actions'] as $a)if($s[$part['id']]===$a['from']){
                $tool=self::tool($part,$a);try{self::apply($p,$s,$part['id'],$a['id'],$tool);$out[]=array('part'=>$part['id'],'action'=>$a['id'],'tool'=>$tool);}catch(InvalidArgumentException $e){}
            }
        }return $out;
    }
    public static function apply(array $p,array $s,string $part,string $action,string $tool='hand'): array {
        foreach($p['parts'] as $m)if($m['id']===$part && self::visible($m,$s))foreach($m['actions'] as $a) {
            if($a['id']!==$action||$s[$part]!==$a['from'])continue;
            if(self::tool($m,$a)!==$tool)throw new InvalidArgumentException('tool');
            if(!self::matches($a['requires']??array(),$s))continue;
            $s[$part]=$a['to'];foreach($a['effects']??array() as $id=>$value)$s[$id]=$value;if(!self::valid_state($p,$s))throw new InvalidArgumentException('blocked');return $s;
        }throw new InvalidArgumentException('blocked');
    }
    public static function won(array $p,array $s): bool {return self::matches($p['win'],$s);}
    public static function key(array $s): string {ksort($s);return json_encode($s);}
    /** Null means unproven/unreachable, never an alleged optimal solution. */
    public static function solve(array $p,?array $start=null,int $limit=50000): ?array {
        $start=$start??self::initial($p);$nodes=array(array($start,-1,null));$seen=array(self::key($start)=>true);$found=-1;
        for($i=0;$i<count($nodes);$i++){
            $s=$nodes[$i][0];if(self::won($p,$s)){$found=$i;break;}
            foreach(self::actions($p,$s) as $a){$next=self::apply($p,$s,$a['part'],$a['action'],$a['tool']);$k=self::key($next);if(isset($seen[$k]))continue;if(count($nodes)>=$limit)return null;$seen[$k]=true;$nodes[]=array($next,$i,$a);}
        }
        if($found<0)return null;$path=array();while($nodes[$found][1]>=0){array_unshift($path,$nodes[$found][2]);$found=$nodes[$found][1];}return $path;
    }
    /** Return only the closing moves, so a reset cannot sweep through occupied parts. */
    public static function reset_path(array $p, array $state): array {
        $initial = self::initial($p);
        $rewind = ($p['construction']['assembly'] ?? '') === 'linked-v1';
        // Some steps, such as cutting a cord, cannot be undone as an ordinary move.
        // For reset, show reassembly by playing a valid route to the current pose in reverse.
        $p['win'] = $rewind ? $state : $initial;
        if ($rewind) $state = $initial;
        $path = self::solve($p, $state);
        if ($path === null) {
            throw new InvalidArgumentException('No safe closing path.');
        }
        $frames = array($state);
        foreach ($path as $move) {
            $state = self::apply($p, $state, $move['part'], $move['action'], $move['tool']);
            $frames[] = $state;
        }
        return array_slice($rewind ? array_reverse($frames) : $frames, 1);
    }

    /** The mounted hardware belongs to a specific recipe. Editors can change copy and finish. */
    private static function check_workbench(array $p): void {
        $shape = $p['construction']['shape'];
        $recipe = require dirname(__DIR__).'/data/'.self::WORKBENCH[$shape].'.php';
        $footprint = static function (array $p): array {
            $parts = array();
            foreach ($p['parts'] as $part) {
                unset($part['label'], $part['visual']['mark']);
                $parts[] = $part;
            }
            return array($parts, $p['interlocks'] ?? array(), $p['channels'] ?? array(), $p['win']);
        };
        // JSON export can round equivalent numeric types. Compare numeric values as well as keys.
        if ($footprint($p) != $footprint($recipe)) {
            throw new InvalidArgumentException('Raspored, hod i pravila ove konstrukcije uređuju se zajedno sa 3D modelom.');
        }
        if ($p['construction']['treasure'] !== $recipe['construction']['treasure']) {
            throw new InvalidArgumentException('Predmet mora odgovarati obliku ležišta.');
        }
    }

    public static function score(int $moves,int $optimal,int $hints,int $resets): int {return max(10,100-2*max(0,$moves-$optimal-2)-array(0,5,15,30)[min(3,max(0,$hints))]-5*$resets);}
    public static function validate(array $p,bool $prove=true): array {
        $fail=static function($message){throw new InvalidArgumentException($message);};
        if(($p['schema']??null)!==1||!is_string($p['id']??null)||!preg_match('/^[a-z0-9-]{2,48}$/D',$p['id'])||!is_int($p['version']??null)||$p['version']<1)$fail('Invalid id/schema/version.');
        foreach(array_merge(array('title','story','hint','artifact'),isset($p['inscription'])?array('inscription'):array()) as $field)foreach(array('sr','en') as $lang)if(!is_string($p[$field][$lang]??null)||strlen($p[$field][$lang])<2||strlen($p[$field][$lang])>1200)$fail('Missing localized '.$field);
        if(!in_array($p['difficulty']??'',array('easy','medium','hard'),true)||!in_array($p['material']??'',array('wood','stone','brass'),true))$fail('Invalid difficulty/material.');
        if(!is_string($p['author']??null)||!is_string($p['license']??null)||empty($p['author'])||empty($p['license'])||!is_string($p['reviewed_on']??null)||empty($p['reviewed_on'])||!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$p['reviewed_on']))$fail('Missing authorship/review.');
        if(!is_array($p['parts']??null)||count($p['parts'])<2||count($p['parts'])>12)$fail('Expected2–12parts.');
        if(array_keys($p['parts'])!==range(0,count($p['parts'])-1))$fail('Parts must be a list.');
        foreach(array('practice','fiction') as $field)if(isset($p[$field])&&!is_bool($p[$field]))$fail('Invalid boolean field.');
        $states=array();foreach($p['parts'] as $m){
            if(!is_string($m['id']??null)||!preg_match('/^[a-z][a-z0-9-]{0,31}$/D',$m['id'])||isset($states[$m['id']]))$fail('Duplicate/invalid part id.');
            if(!in_array($m['type']??'',self::TYPES,true)||!is_int($m['max']??null)||$m['max']<1||$m['max']>7||!is_int($m['initial']??null)||$m['initial']<0||$m['initial']>$m['max'])$fail('Invalid mechanism states.');
            foreach(array('sr','en') as $l)if(empty($m['label'][$l])||!is_string($m['label'][$l])||strlen($m['label'][$l])>120)$fail('Missing part label.');
            foreach(array('position','size') as $v){if(!is_array($m[$v]??null)||array_keys($m[$v])!==array(0,1,2))$fail('Invalid geometry.');foreach($m[$v] as $n)if((!is_int($n)&&!is_float($n))||!is_finite((float)$n)||abs((float)$n)>4||($v==='size'&&$n<=0))$fail('Geometry out of bounds.');}
            if(isset($m['tool'])&&!in_array($m['tool'],self::TOOLS,true))$fail('Unknown tool.');
            if(isset($m['appearance'])&&!in_array($m['appearance'],self::APPEARANCES,true))$fail('Unknown appearance.');
            $compatible=array('screw'=>'rotator','cord'=>'removable','peg'=>'button');if(isset($compatible[$m['appearance']??''])&&$compatible[$m['appearance']]!==$m['type'])$fail('Appearance does not match mechanism.');
            $states[$m['id']]=$m['max'];
        }
        $conditions=static function($map)use($states,$fail){if(!is_array($map))$fail('Expected condition map.');foreach($map as $id=>$v)if(!isset($states[$id])||!is_int($v)||$v<0||$v>$states[$id])$fail('Unknown reference/state.');};
        if(isset($p['construction'])){
            $c=$p['construction'];if(!is_array($c)||!is_string($c['shape']??null)||!in_array($c['finish']??'',array('walnut','oak','ebony','copper','steel','ivory'),true)||!in_array($c['treasure']??'',array('key','compass','star','scroll','film'),true))$fail('Invalid construction.');
            $profile = $c['assembly'] ?? null;
            if (array_key_exists('enclosure', $c) && ($c['enclosure'] !== 'concealed' || !$profile ||
                in_array($c['shape'], array('rail-block', 'covered-rail-block'), true))) $fail('Invalid enclosure.');
            if (isset(self::WORKBENCH[$c['shape']])) {
                if ($profile !== 'workbench-v1') $fail('This construction needs the workbench assembly.');
            } elseif (!in_array($c['shape'], array('joinery','cabinet','astrolabe','labyrinth','vault','reliquary','pagoda','book','toolchest','cylinder'), true) || !in_array($profile, array(null,'linked-v1'), true)) {
                $fail('Invalid mechanical assembly.');
            }
            if(!is_array($c['marks']??array())||count($c['marks']??array())>8)$fail('Invalid engraving list.');foreach($c['marks']??array() as $mark)if(!is_string($mark)||strlen($mark)>160)$fail('Invalid engraving.');
        }
        foreach($p['parts'] as $m)if(isset($m['visual'])){
            $v=$m['visual'];if(!is_array($v)||!in_array($v['face']??'front',array('front','back','left','right','top','bottom'),true))$fail('Invalid part mount.');
            if(isset($v['mark'])&&(!is_string($v['mark'])||strlen($v['mark'])>80))$fail('Invalid part engraving.');
            if(isset($v['cross'])&&(!is_string($v['cross'])||!isset($states[$v['cross']])))$fail('Invalid cross-axis reference.');
            if(isset($v['motion'])){$motion=$v['motion'];if(!is_array($motion)||!in_array($motion['mode']??'',array('translate','rotate'),true)||!in_array($motion['axis']??'',array('x','y','z'),true)||(!is_int($motion['travel']??null)&&!is_float($motion['travel']??null))||!is_finite((float)$motion['travel'])||abs((float)$motion['travel'])>($motion['mode']==='rotate'?6.4:4))$fail('Invalid mechanical motion.');if(isset($motion['pivot'])){if(!is_array($motion['pivot'])||array_keys($motion['pivot'])!==array(0,1,2))$fail('Invalid pivot.');foreach($motion['pivot'] as $n)if((!is_int($n)&&!is_float($n))||!is_finite((float)$n)||abs((float)$n)>4)$fail('Invalid pivot.');}}
        }
        if(!is_array($p['interlocks']??array())||count($p['interlocks']??array())>48)$fail('Invalid interlocks.');foreach($p['interlocks']??array() as $rule){if(!is_array($rule)||empty($rule['when'])||empty($rule['requires']))$fail('Invalid interlock.');$conditions($rule['when']);$conditions($rule['requires']);}
        if(!is_array($p['channels']??array())||count($p['channels']??array())>4)$fail('Invalid channels.');foreach($p['channels']??array() as $channel){if(!is_array($channel)||!is_array($channel['parts']??null)||count($channel['parts'])<2||count($channel['parts'])>3||!is_array($channel['cells']??null)||!count($channel['cells'])||count($channel['cells'])>64)$fail('Invalid channel.');foreach($channel['parts'] as $id)if(!is_string($id)||!isset($states[$id]))$fail('Unknown channel part.');if(count(array_unique($channel['parts']))!==count($channel['parts']))$fail('Repeated channel axis.');foreach($channel['cells'] as $cell){if(!is_array($cell)||count($cell)!==count($channel['parts'])||array_keys($cell)!==range(0,count($cell)-1))$fail('Invalid channel cell.');foreach($cell as $i=>$value)if(!is_int($value)||$value<0||$value>$states[$channel['parts'][$i]])$fail('Invalid channel position.');}}
        if(!self::valid_state($p,self::initial($p)))$fail('Initial state violates physical interlocks.');
        $conditions($p['win']??null);if(empty($p['win']))$fail('Missing win condition.');
        foreach($p['parts'] as $m){$conditions($m['reveal']??array());if(!is_array($m['actions']??null)||!count($m['actions'])||count($m['actions'])>16)$fail('Invalid actions.');$ids=array();$pairs=array();foreach($m['actions'] as $a){
            if(!is_string($a['id']??null)||!preg_match('/^[a-z0-9-]{1,32}$/D',$a['id'])||isset($ids[$a['id']]))$fail('Duplicate/invalid action.');$ids[$a['id']]=1;
            foreach(array('from','to') as $key)if(!is_int($a[$key]??null)||$a[$key]<0||$a[$key]>$m['max'])$fail('Invalid transition.');
            if(isset($a['tool'])&&!in_array($a['tool'],self::TOOLS,true))$fail('Unknown action tool.');
            if($a['from']===$a['to'])$fail('No-op action.');$pair=$a['from'].':'.$a['to'];if(isset($pairs[$pair]))$fail('Ambiguous transition.');$pairs[$pair]=1;if(isset($a['effects'][$m['id']]))$fail('Primary state cannot be overridden by effects.');$conditions($a['requires']??array());$conditions($a['effects']??array());
        }}
        if (($p['construction']['assembly'] ?? '') === 'workbench-v1') self::check_workbench($p);
        if(self::won($p,self::initial($p)))$fail('Puzzle already solved.');
        if($prove){$path=self::solve($p);if($path===null)$fail('No proven solution within50000states.');$p['optimal']=count($path);}
        return $p;
    }
}
