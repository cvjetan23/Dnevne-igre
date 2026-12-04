<?php
/** Pure finite-state rules. No WordPress, rendering or client clocks. */
final class PK_Engine {
    const TOOLS = array('hand','screwdriver','scissors','hammer');
    const APPEARANCES = array('mechanism','screw','cord','peg');
    const TOOL_BY_APPEARANCE = array('screw'=>'screwdriver','cord'=>'scissors','peg'=>'hammer');
    public static function tool(array $part,array $action): string {return $action['tool']??$part['tool']??self::TOOL_BY_APPEARANCE[$part['appearance']??'']??'hand';}
    const TYPES = array('slider','rotator','button','lever','hinge','removable','lock');
    public static function initial(array $p): array { $s=array(); foreach($p['parts'] as $part)$s[$part['id']]=$part['initial']; return $s; }
    public static function matches(array $conditions,array $s): bool {
        foreach($conditions as $id=>$value) if(!array_key_exists($id,$s)||$s[$id]!==$value)return false;
        return true;
    }
    public static function visible(array $part,array $s): bool {return self::matches($part['reveal']??array(),$s);}
    public static function actions(array $p,array $s): array {
        $out=array();foreach($p['parts'] as $part) {
            if(!self::visible($part,$s))continue;
            foreach($part['actions'] as $a)if($s[$part['id']]===$a['from']&&self::matches($a['requires']??array(),$s))$out[]=array('part'=>$part['id'],'action'=>$a['id'],'tool'=>self::tool($part,$a));
        }return $out;
    }
    public static function apply(array $p,array $s,string $part,string $action,string $tool='hand'): array {
        foreach($p['parts'] as $m)if($m['id']===$part && self::visible($m,$s))foreach($m['actions'] as $a) {
            if($a['id']!==$action||$s[$part]!==$a['from'])continue;
            if(self::tool($m,$a)!==$tool)throw new InvalidArgumentException('tool');
            if(!self::matches($a['requires']??array(),$s))continue;
            $s[$part]=$a['to']; foreach($a['effects']??array() as $id=>$value)$s[$id]=$value;return $s;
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
        $conditions($p['win']??null);if(empty($p['win']))$fail('Missing win condition.');
        foreach($p['parts'] as $m){$conditions($m['reveal']??array());if(!is_array($m['actions']??null)||!count($m['actions'])||count($m['actions'])>16)$fail('Invalid actions.');$ids=array();$pairs=array();foreach($m['actions'] as $a){
            if(!is_string($a['id']??null)||!preg_match('/^[a-z0-9-]{1,32}$/D',$a['id'])||isset($ids[$a['id']]))$fail('Duplicate/invalid action.');$ids[$a['id']]=1;
            foreach(array('from','to') as $key)if(!is_int($a[$key]??null)||$a[$key]<0||$a[$key]>$m['max'])$fail('Invalid transition.');
            if(isset($a['tool'])&&!in_array($a['tool'],self::TOOLS,true))$fail('Unknown action tool.');
            if($a['from']===$a['to'])$fail('No-op action.');$pair=$a['from'].':'.$a['to'];if(isset($pairs[$pair]))$fail('Ambiguous transition.');$pairs[$pair]=1;if(isset($a['effects'][$m['id']]))$fail('Primary state cannot be overridden by effects.');$conditions($a['requires']??array());$conditions($a['effects']??array());
        }}
        if(self::won($p,self::initial($p)))$fail('Puzzle already solved.');
        if($prove){$path=self::solve($p);if($path===null)$fail('No proven solution within50000states.');$p['optimal']=count($path);}
        return $p;
    }
}
