<?php
defined('ABSPATH') || exit;

final class DI_Player_Views {
    public static function content() {
        $view=DI_Accounts::view();
        if ($view==='ranking') {self::ranking();return;}
        if (!is_user_logged_in()) {
            echo '<section class="di-player-welcome"><p class="di-eyebrow">Tvoje mesto za svaki dan</p><h1>'.($view==='login'?'Prijavi se i nastavi igru':'Jedan nalog. Sve tvoje igre.').'</h1><p>Sačuvaj omiljene igre, nastavi započeti izazov na drugom uređaju i prati svoje rezultate.</p><button class="di-primary" type="button" data-di-open>Prijavi se ili napravi nalog</button><p>Igranje je besplatno i dostupno i bez naloga.</p><noscript>Za prozor prijave uključi JavaScript ili koristi <a href="'.esc_url(wp_login_url(DI_Accounts::url())).'">WordPress prijavu</a>.</noscript></section>';return;
        }
        if ($view==='login') {echo '<p>Već si prijavljen/a. <a href="'.esc_url(DI_Accounts::url()).'">Otvori Moj dan</a>.</p>';return;}
        DI_Players::sync();$user=get_current_user_id();$games=DI_Players::games();$metrics=DI_Players::metrics($user);$done=(int)$metrics['done'];$best=$metrics['best'];$streak=(int)$metrics['streak'];
        echo '<div class="di-player-dashboard"><header class="di-player-greeting"><div><p class="di-eyebrow">Tvoj privatni profil</p><h1>Zdravo, '.esc_html(DI_Players::alias($user)).'.</h1><p>Novi izazovi, poznato dobro mesto. Izaberi šta danas igraš.</p></div><button class="di-secondary" type="button" data-di-logout>Odjavi se</button></header><div class="di-player-stats">';
        foreach(array('Završene partije'=>$done,'Prosečan rezultat'=>$done?number_format_i18n((float)$metrics['average'],1).' / 100':'—','Najbolji rezultat'=>$best!==null?$best.' / 100':'—','Niz igranja'=>$streak.' dana') as $label=>$value)echo '<div><span>'.esc_html($label).'</span><strong>'.esc_html($value).'</strong></div>';
        echo '</div><section aria-labelledby="di-favorites-title"><div class="di-player-heading"><h2 id="di-favorites-title">Tvoje omiljene</h2><a href="'.esc_url(home_url('/#katalog')).'">Uredi u katalogu →</a></div><div class="di-player-favorites" data-di-favorites>';
        $favorites=DI_Players::favorites($user);foreach(dnevne_igrice_games() as $game){if(in_array((string)$game['id'],$favorites,true))echo '<a class="di-favorite-pill" href="'.esc_url(dnevne_igrice_game_link($game['url'])).'">♡ '.esc_html($game['name']).'</a>';}
        if(!$favorites)echo '<p>Dodaj igre srcem u katalogu. Omiljene će te čekati i na drugom uređaju.</p>';
        echo '</div></section><section aria-labelledby="di-today-title"><div class="di-player-heading"><h2 id="di-today-title">Tvoj današnji krug</h2><span>'.esc_html(wp_date('j. n. Y.',null,new DateTimeZone('Europe/Belgrade'))).'</span></div><div class="di-player-grid">';
        foreach($games as $slug=>$game){$row=DI_Players::row($user,$slug,DI_Players::today());$complete=$row && $row['points']!==null;$started=$row && $row['started_at'];$status=$complete?'Završeno':($started?'U toku':'Novi izazov');$detail=$complete?$row['points'].' / 100 poena':($started?$row['progress'].' / '.$row['total'].' koraka':'Čeka tvoj prvi potez');
            echo '<article class="di-player-card'.($complete?' is-complete':'').'"><span class="di-player-state">'.esc_html($status).'</span><h3>'.esc_html($game['name']).'</h3><p>'.esc_html($detail).'</p><div><a class="di-primary" href="'.esc_url($game['url']).'">'.($complete?'Pogledaj rezultat':($started?'Nastavi igru':'Zaigraj')).'</a><a href="'.esc_url(add_query_arg('igra',$slug,DI_Accounts::url('ranking'))).'">Rang-lista</a></div></article>';
        }
        echo '</div></section><section aria-labelledby="di-history-title"><div class="di-player-heading"><h2 id="di-history-title">Tvoja istorija</h2></div>';
        $filter=sanitize_key($_GET['igra']??'');if(!isset($games[$filter]))$filter='';$page=max(1,min(10000,absint($_GET['istorija']??1)));
        echo '<form class="di-player-filters" method="get"><label>Izaberi igru <select name="igra"><option value="">Sve naše igre</option>';foreach($games as $slug=>$game)echo '<option value="'.esc_attr($slug).'" '.selected($slug,$filter,false).'>'.esc_html($game['name']).'</option>';echo '</select></label><button class="di-secondary">Prikaži</button></form>';
        $rows=DI_Players::history($user,26,($page-1)*25,$filter);$more=count($rows)>25;$rows=array_slice($rows,0,25);
        if(!$rows)echo '<p>Ovde će se pojaviti tvoje završene dnevne partije.</p>';else{echo '<div class="di-player-table"><table><thead><tr><th>Dan</th><th>Igra</th><th>Rezultat</th></tr></thead><tbody>';foreach($rows as $row)echo '<tr><td>'.esc_html($row['played_on']).'</td><th>'.esc_html($games[$row['game_key']]['name']??$row['game_key']).'</th><td>'.(int)$row['points'].' / 100</td></tr>';echo '</tbody></table></div>';}
        echo '<nav class="di-player-pagination" aria-label="Istorija partija">';if($page>1)echo '<a href="'.esc_url(add_query_arg(array('istorija'=>$page-1,'igra'=>$filter))).'">← Prethodne</a>';if($more)echo '<a href="'.esc_url(add_query_arg(array('istorija'=>$page+1,'igra'=>$filter))).'">Starije →</a>';echo '</nav></section>';
        if(class_exists('SND_Progress')){
            $geography=SND_Progress::summary($user);$has_progress=false;foreach($geography as $entry)if($entry['practice_count']||$entry['discovered'])$has_progress=true;
            if($has_progress){echo '<section><h2>Tvoje istraživanje Srbije</h2><p>Sačuvana vežbanja i upoznate teritorije ostaju deo tvog naloga.</p><div class="di-player-grid">';foreach($geography as $kind=>$entry){if(!$entry['practice_count']&&!$entry['discovered'])continue;$names=SND_Kinds::labels();echo '<article class="di-player-card"><h3>'.esc_html($names[$kind]).'</h3><p>Upoznate teritorije: '.count($entry['discovered']).' · Vežbanja: '.(int)$entry['practice_count'].'</p><a href="'.esc_url(SND_Site::url($kind)).'">Nastavi istraživanje →</a></article>';}echo '</div></section>';}
        }
        $profile=DI_Players::profile($user);
        echo '<section class="di-player-settings"><h2>Tvoj nalog</h2><p>Profil i istoriju vidiš samo ti. Na rang-listama koristi se tvoj nadimak.</p><form data-di-profile><label for="di-nickname">Nadimak na rang-listama</label><input id="di-nickname" name="nickname" minlength="2" maxlength="32" value="'.esc_attr(DI_Players::alias($user)).'" required><label class="di-check"><input type="checkbox" name="hidden" value="1" '.checked(!empty($profile['hidden']),true,false).'> Sakrij me sa javnih rang-lista</label><button class="di-primary">Sačuvaj podešavanja</button><p role="status" data-di-profile-status></p></form>';
        if(DI_Google_Identity::enabled())DI_Google_Identity::render('link');
        echo '</section></div>';
    }
    public static function ranking() {
        $games=DI_Players::games();$slug=sanitize_key($_GET['igra']??'');if(!isset($games[$slug]))$slug=array_key_first($games);
        echo '<section class="di-player-ranking"><p class="di-eyebrow">Jedna igra. Jedan dnevni pokušaj.</p><h1>Rang-lista</h1>';
        if(!$slug){echo '<p>Trenutno nema aktivnih igara.</p></section>';return;}
        $period=in_array($_GET['period']??'',array('day','month','all'),true)?$_GET['period']:'day';$page=max(1,min(10000,absint($_GET['strana']??1)));
        echo '<form class="di-player-filters"><label>Igra <select name="igra">';foreach($games as $key=>$game)echo '<option value="'.esc_attr($key).'" '.selected($slug,$key,false).'>'.esc_html($game['name']).'</option>';echo '</select></label><label>Period <select name="period">';foreach(array('day'=>'Danas','month'=>'Ovaj mesec','all'=>'Ukupno u sezoni') as $key=>$label)echo '<option value="'.$key.'" '.selected($period,$key,false).'>'.$label.'</option>';echo '</select></label><button class="di-primary">Prikaži</button></form>';
        $board=DI_Players::ranking($slug,$period,$page);echo '<p>'.esc_html($games[$slug]['name']).' · Broj igrača: '.(int)$board['count'].'</p>';
        if($board['mine'])echo '<p class="di-player-my-rank">Tvoje mesto: <strong>'.(int)$board['mine']['rank'].'.</strong> · '.(int)$board['mine']['points'].' poena</p>';
        if(!$board['rows'])echo '<p>Još nema rezultata za ovaj izbor. Odigraj današnji izazov i pokreni takmičenje.</p>';else {echo '<div class="di-player-table"><table><thead><tr><th>Mesto</th><th>Igrač</th><th>Poeni</th><th>Dana</th><th>Prosek</th></tr></thead><tbody>';foreach($board['rows'] as $row)echo '<tr'.($row['me']?' class="is-me"':'').'><td>'.$row['rank'].'.</td><th>'.esc_html($row['nickname']).($row['me']?' <small>Ti</small>':'').'</th><td>'.$row['points'].'</td><td>'.$row['days'].'</td><td>'.esc_html(number_format_i18n($row['average'],1)).'</td></tr>';echo '</tbody></table></div>';}
        echo '<nav class="di-player-pagination" aria-label="Stranice rang-liste">';if($page>1)echo '<a href="'.esc_url(add_query_arg('strana',$page-1)).'">← Prethodna</a>';if($page*25<$board['count'])echo '<a href="'.esc_url(add_query_arg('strana',$page+1)).'">Sledeća →</a>';echo '</nav><p>Jednaki poeni znače deljeno mesto. Vežbanje i test partije ne ulaze u listu. Dnevni izazov menja se u ponoć po vremenu u Srbiji.</p><a href="'.esc_url($games[$slug]['url']).'">Otvori igru →</a></section>';
    }
}
