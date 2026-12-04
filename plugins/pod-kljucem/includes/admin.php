<?php
defined('ABSPATH') || exit;
final class PK_Admin {
    public static function url(): string {return admin_url('admin.php?page=pod-kljucem');}
    public static function menu(): void {add_menu_page('Pod ključem','Pod ključem','manage_options','pod-kljucem',array(__CLASS__,'page'),'dashicons-lock',58);}
    public static function page(): void {
        if(!current_user_can('manage_options'))return;global $wpdb;$rows=array_merge(PK_Content::all(),PK_Content::all(true));$key=isset($_GET['edit'])&&is_string($_GET['edit'])?sanitize_text_field(wp_unslash($_GET['edit'])):'';$p=$key?PK_Content::by_key($key):null;
        if(!$p){$p=require dirname(__DIR__).'/data/prvi-kljuc.php';$p['id']='nova-kutija';}else{$p['version']++;unset($p['optimal']);}
        $days=$wpdb->get_results('SELECT * FROM '.PK_Content::table('schedule').' ORDER BY day_key DESC LIMIT 30',ARRAY_A);
        ?>
        <div class="wrap"><h1>Pod ključem — zagonetke i raspored</h1>
        <p>Status igre: <strong><?php echo esc_html(class_exists('DI_Game_Hub')?DI_Game_Hub::status(PK_SLUG):'nedostaje zajednički dodatak'); ?></strong>. Objavljivanje igre kontroliše panel <a href="<?php echo esc_url(admin_url('edit.php?post_type=di_game&page=dnevne-igrice-nase-igre')); ?>">Naše igre</a>. Pregled ne utiče na rang-listu.</p>
        <?php if(isset($_GET['saved'])): ?><div class="notice notice-success"><p>Sačuvano i provereno.</p></div><?php endif; ?>
        <h2>Proverene verzije</h2><table class="widefat striped"><thead><tr><th>Naziv</th><th>Verzija</th><th>Režim</th><th>Optimalno</th><th>Akcije</th></tr></thead><tbody>
        <?php foreach($rows as $row):$q=json_decode($row['payload'],true);?><tr><td><?php echo esc_html($q['title']['sr']); ?></td><td><?php echo (int)$q['version']; ?></td><td><?php echo $row['practice']?'Vežba':'Dnevna'; ?></td><td><?php echo (int)$q['optimal']; ?><details><summary>Rešenje</summary><ol><?php foreach(PK_Engine::solve($q)??array() as $step){foreach($q['parts'] as $mechanism)if($mechanism['id']===$step['part'])foreach($mechanism['actions'] as $action)if($action['id']===$step['action'])echo '<li>'.esc_html($mechanism['label']['sr'].' → '.$action['to']).'</li>';} ?></ol></details></td><td><a href="<?php echo esc_url(add_query_arg('edit',$row['puzzle_key'],self::url())); ?>">Nova verzija / dupliraj</a> · <a target="_blank" rel="noopener" href="<?php echo esc_url(add_query_arg('pk_preview',$row['puzzle_key'],get_permalink(pk_page()))); ?>">3D pregled</a> · <a href="<?php echo esc_url(wp_nonce_url(add_query_arg(array('action'=>'pk_content','operation'=>'export','key'=>$row['puzzle_key']),admin_url('admin-post.php')),'pk_content')); ?>">JSON izvoz</a></td></tr><?php endforeach; ?>
        </tbody></table>
        <h2>Dodaj zagonetku / novu verziju</h2><p>JSON možeš nalepiti ili uvesti iz datoteke. Za duplikat promeni id i naziv. Za izmenu povećaj version. Postojeće verzije i započete partije ostaju nepromenjene. Poznati mehanizmi: slider, rotator, button, lever, hinge, removable, lock.</p>
        <form method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="pk_content"><input type="hidden" name="operation" value="save"><?php wp_nonce_field('pk_content'); ?>
        <p><label for="pk-json">Konfiguracija zagonetke</label></p><textarea id="pk-json" name="json" rows="22" style="width:100%;max-width:1100px;font-family:monospace" spellcheck="false"><?php echo esc_textarea(wp_json_encode($p,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); ?></textarea>
        <p><label>ili JSON datoteka <input type="file" name="puzzle" accept="application/json,.json"></label></p><p><label><input type="checkbox" name="reviewed" value="1" required> Proverio/la sam sadržaj, izvore, licence, geometriju i 3D interakciju.</label></p><button class="button button-primary">Proveri rešivost i sačuvaj novu verziju</button></form>
        <h2>Zakazivanje</h2><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="pk_content"><input type="hidden" name="operation" value="schedule"><?php wp_nonce_field('pk_content'); ?><label>Datum <input type="date" name="day" required min="<?php echo esc_attr(PK_Store::today()); ?>"></label> <label>Zagonetka <select name="key"><?php foreach(PK_Content::all() as $row):$q=json_decode($row['payload'],true);?><option value="<?php echo esc_attr($row['puzzle_key']); ?>"><?php echo esc_html($q['title']['sr'].' v'.$q['version']); ?></option><?php endforeach; ?></select></label> <button class="button">Zakaži</button></form>
        <p>Europe/Belgrade. Ako nema rasporeda, prvi zahtev dana trajno bira proverenu rezervu. Današnji izbor se ne menja nakon prve započete partije.</p>
        <ul><?php foreach($days as $d):?><li><?php echo esc_html($d['day_key'].' — '.(PK_Content::by_key($d['puzzle_key'])['title']['sr']??'Nedostaje')); ?> <?php echo $d['fallback']?'<strong>Rezervni izazov — nije bio zakazan</strong>':'Zakazano'; ?></li><?php endforeach; ?></ul>
        <h2>Prijave problema</h2><?php $reports=$wpdb->get_results('SELECT * FROM '.PK_Content::table('reports').' ORDER BY id DESC LIMIT 30',ARRAY_A);if(!$reports)echo '<p>Nema prijavljenih problema.</p>';foreach($reports as $report):?><details><summary><?php echo esc_html($report['created_at'].' · '.$report['category']); ?></summary><p><?php echo esc_html($report['description']); ?></p><pre style="white-space:pre-wrap"><?php echo esc_html($report['diagnostic']); ?></pre></details><?php endforeach; ?>
        <h2>Statistika</h2><?php $metrics=$wpdb->get_results('SELECT scope,COUNT(*) total FROM '.PK_Content::table('rounds').' GROUP BY scope',ARRAY_A);foreach($metrics as $m)echo '<p>'.esc_html($m['scope'].': '.$m['total'].' partija').'</p>'; ?><p>Zvanični počeci, završeci i uspešnost dostupni su u zajedničkoj analitici. Test, arhiva i vežba su izuzeti.</p></div>
        <?php
    }
    public static function handle(): void {
        if(!current_user_can('manage_options'))wp_die('Nedozvoljen pristup.','Pod ključem',array('response'=>403));check_admin_referer('pk_content');$op=sanitize_key($_REQUEST['operation']??'');global $wpdb;
        if($op==='export'){$key=is_string($_GET['key']??null)?sanitize_text_field(wp_unslash($_GET['key'])):'';$p=PK_Content::by_key($key);if(!$p)wp_die('Nema verzije.');nocache_headers();header('Content-Type: application/json; charset=utf-8');header('Content-Disposition: attachment; filename="'.sanitize_file_name($p['id'].'-v'.$p['version'].'.json').'"');echo wp_json_encode($p,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);exit;}
        if($_SERVER['REQUEST_METHOD']!=='POST')wp_die('Potreban je POST.');
        if($op==='save'){
            if(empty($_POST['reviewed']))wp_die('Potvrdi uredničku proveru.');$raw=is_string($_POST['json']??null)?wp_unslash($_POST['json']):'';
            if(!empty($_FILES['puzzle']['tmp_name'])){if($_FILES['puzzle']['error']!==UPLOAD_ERR_OK||$_FILES['puzzle']['size']>100000||!is_uploaded_file($_FILES['puzzle']['tmp_name']))wp_die('Neispravna JSON datoteka.');$raw=file_get_contents($_FILES['puzzle']['tmp_name']);}
            if(strlen($raw)>100000)wp_die('Konfiguracija je prevelika.');$p=json_decode($raw,true);if(!is_array($p))wp_die('Neispravan JSON.');$p['reviewed_on']=PK_Store::today();$result=PK_Content::save($p);if(is_wp_error($result))wp_die(esc_html($result->get_error_message()));
        }elseif($op==='schedule'){
            $day=is_string($_POST['day']??null)?$_POST['day']:'';$key=is_string($_POST['key']??null)?$_POST['key']:'';$p=PK_Content::by_key($key);$dt=DateTimeImmutable::createFromFormat('!Y-m-d',$day);
            if(!$dt||$dt->format('Y-m-d')!==$day||$day<PK_Store::today()||!$p||!empty($p['practice']))wp_die('Neispravan datum ili zagonetka.');
            // Hold a short database transaction to avoid schedule/start races.
            $lock='pk_schedule_'.$day;$lease=DI_Account_Lock::acquire($lock);if(!$lease)wp_die('Pokušaj ponovo.');
            try{$count=(int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.PK_Content::table('rounds')." WHERE day_key=%s AND scope IN ('daily','test-daily')",$day));if($count){DI_Account_Lock::release($lock,$lease);wp_die('Izazov je već započet. Zakaži novu verziju za drugi dan.');}$wpdb->replace(PK_Content::table('schedule'),array('day_key'=>$day,'puzzle_key'=>$key,'fallback'=>0));}finally{DI_Account_Lock::release($lock,$lease);}
        }else wp_die('Nepoznata akcija.');wp_safe_redirect(add_query_arg('saved','1',self::url()));exit;
    }
}
add_action('admin_menu',array('PK_Admin','menu'));
add_action('admin_post_pk_content',array('PK_Admin','handle'));
