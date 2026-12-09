<?php
defined('ABSPATH') || exit;
final class PK_Content {
    public static function table(string $name): string {global $wpdb;return $wpdb->prefix.'pk_'.$name;}
    public static function install(): void {
        global $wpdb;require_once ABSPATH.'wp-admin/includes/upgrade.php';$c=$wpdb->get_charset_collate();
        dbDelta('CREATE TABLE '.self::table('puzzles')." (
            puzzle_key char(64) NOT NULL,
            puzzle_id varchar(48) NOT NULL,
            revision int unsigned NOT NULL,
            practice tinyint unsigned NOT NULL DEFAULT 0,
            payload longtext NOT NULL,
            created_at datetime NOT NULL,
            PRIMARY KEY  (puzzle_key),
            UNIQUE KEY puzzle_revision (puzzle_id,revision)
        ) $c ENGINE=InnoDB;");
        dbDelta('CREATE TABLE '.self::table('schedule')." (
            day_key date NOT NULL,
            puzzle_key char(64) NOT NULL,
            fallback tinyint unsigned NOT NULL DEFAULT 0,
            PRIMARY KEY  (day_key)
        ) $c ENGINE=InnoDB;");
        self::seed();
    }
    private static function seed(): bool {
        $complete = true;
        foreach (glob(dirname(__DIR__).'/data/*.php') as $file) {
            $puzzle = require $file;
            if (self::get($puzzle['id'], $puzzle['version'])) continue;
            $saved = self::save($puzzle);
            if (is_wp_error($saved) && !self::get($puzzle['id'], $puzzle['version'])) $complete = false;
        }
        return $complete;
    }
    public static function upgrade(): void {
        if ((int)get_option('pk_content_seed_version') < 8 && self::seed()) {
            update_option('pk_content_seed_version',8,false);
        }
    }
    public static function save(array $p) {
        global $wpdb;try{$p=PK_Engine::validate($p);}catch(InvalidArgumentException $e){return new WP_Error('pk_invalid',$e->getMessage());}
        if(self::get($p['id'],$p['version']))return new WP_Error('pk_immutable','Verzija već postoji. Povećaj version; objavljene verzije se ne prepisuju.');
        $json=wp_json_encode($p);$key=hash('sha256',$json);$n=$wpdb->insert(self::table('puzzles'),array('puzzle_key'=>$key,'puzzle_id'=>$p['id'],'revision'=>$p['version'],'practice'=>(int)!empty($p['practice']),'payload'=>$json,'created_at'=>gmdate('Y-m-d H:i:s')));
        return $n?$key:new WP_Error('pk_storage','Sadržaj nije sačuvan.');
    }
    public static function get(string $id,int $version): ?array {global $wpdb;$json=$wpdb->get_var($wpdb->prepare('SELECT payload FROM '.self::table('puzzles').' WHERE puzzle_id=%s AND revision=%d',$id,$version));return $json?json_decode($json,true):null;}
    public static function by_key(string $key): ?array {global $wpdb;$json=$wpdb->get_var($wpdb->prepare('SELECT payload FROM '.self::table('puzzles').' WHERE puzzle_key=%s',$key));return $json?json_decode($json,true):null;}
    public static function all(bool $practice=false): array {global $wpdb;$rows=$wpdb->get_results($wpdb->prepare('SELECT * FROM '.self::table('puzzles').' WHERE practice=%d ORDER BY puzzle_id,revision DESC',(int)$practice),ARRAY_A);$unique=array();foreach($rows as $r)if(!isset($unique[$r['puzzle_id']]))$unique[$r['puzzle_id']]=$r;return array_values($unique);}
    public static function day(string $day): array {
        global $wpdb;$table=self::table('schedule');$key=$wpdb->get_var($wpdb->prepare("SELECT puzzle_key FROM $table WHERE day_key=%s",$day));
        if (!$key) {
            $all = self::all();
            if (!$all) throw new RuntimeException('No reviewed puzzles.');
            $id = self::rotation_id($day);
            $candidates = array_column($all, 'puzzle_key', 'puzzle_id');
            $key = $candidates[$id] ?? $all[abs(crc32($day))%count($all)]['puzzle_key'];
            $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $table (day_key,puzzle_key,fallback) VALUES (%s,%s,1)",$day,$key));
            $key = $wpdb->get_var($wpdb->prepare("SELECT puzzle_key FROM $table WHERE day_key=%s",$day));
        }
        $p=self::by_key((string)$key);if(!$p)throw new RuntimeException('Missing scheduled puzzle.');return $p;
    }
    private static function rotation_id(string $day): string {
        $zone = new DateTimeZone('Europe/Belgrade');
        $date = new DateTimeImmutable($day, $zone);
        $start = new DateTimeImmutable('2026-12-08', $zone);
        if ($date < $start) {
            $weekly = array('prvi-kljuc','skriveni-mehanizam','tajna-casovnicara','drveni-lavirint','zaboravljeni-sef','alhemicareva-tajna','majstor-mehanizama');
            return $weekly[(int)$date->format('N') - 1];
        }
        $expanded = new DateTimeImmutable('2026-12-09', $zone);
        if ($date >= $expanded) {
            $order = array(
                'kolosecni-blok', 'prvi-kljuc', 'slovoslagaceva-kaseta', 'skriveni-mehanizam',
                'merna-stega', 'tajna-casovnicara', 'signalna-skrinja', 'drveni-lavirint',
                'filmski-magazin', 'zaboravljeni-sef', 'geometrov-instrument', 'alhemicareva-tajna', 'majstor-mehanizama',
            );
            return $order[$expanded->diff($date)->days % count($order)];
        }
        $order = array(
            'slovoslagaceva-kaseta', 'skriveni-mehanizam', 'tajna-casovnicara',
            'signalna-skrinja', 'drveni-lavirint', 'zaboravljeni-sef',
            'geometrov-instrument', 'alhemicareva-tajna', 'majstor-mehanizama', 'prvi-kljuc',
        );
        return $order[$start->diff($date)->days % count($order)];
    }
    public static function archives(): array {global $wpdb;return $wpdb->get_results($wpdb->prepare('SELECT s.day_key,p.payload FROM '.self::table('schedule').' s JOIN '.self::table('puzzles').' p ON p.puzzle_key=s.puzzle_key WHERE s.day_key<%s ORDER BY s.day_key DESC LIMIT 30',PK_Store::today()),ARRAY_A);}
}
