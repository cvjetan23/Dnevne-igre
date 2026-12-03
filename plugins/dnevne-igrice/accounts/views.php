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
        $today_rows=array();$today_complete=0;foreach($games as $slug=>$game){$today_rows[$slug]=DI_Players::row($user,$slug,DI_Players::today());if($today_rows[$slug]&&$today_rows[$slug]['points']!==null)++$today_complete;}
        echo '<div class="di-player-dashboard"><header class="di-player-greeting"><div><p class="di-eyebrow">Svakog dana nešto novo</p><h1>Moj dan<span class="di-heading-dot">.</span></h1><p>Zdravo, '.esc_html(DI_Players::alias($user)).'.</p><p class="di-greeting-note">Tvoje omiljene igre, mali izazovi i veliki napredak.</p></div><div class="di-greeting-tools"><span class="di-private-pill">◈ Privatni nalog</span><button class="di-secondary" type="button" data-di-logout>Odjavi se</button></div><span class="di-hero-tiles" aria-hidden="true"><i></i><i></i><i></i><i></i></span></header><nav class="di-player-tabs" aria-label="Tvoj profil"><a href="#di-today-title">Današnje igre</a><a href="#di-history-title">Istorija</a><a href="#di-profile-settings">Podešavanja</a></nav><div class="di-player-stats">';
        $streak_copy=$streak.' '.($streak%10===1&&$streak%100!==11?'dan':'dana');
        foreach(array('Završene partije'=>$done,'Prosečan rezultat'=>$done?number_format((float)$metrics['average'],1,',','.').' / 100':'—','Najbolji rezultat'=>$best!==null?$best.' / 100':'—','Niz igranja'=>$streak_copy) as $label=>$value)echo '<div><span>'.esc_html($label).'</span><strong>'.esc_html($value).'</strong></div>';
        echo '</div><section class="di-favorites-section" aria-labelledby="di-favorites-title"><div class="di-player-heading"><h2 id="di-favorites-title">Tvoje omiljene</h2><a href="'.esc_url(get_permalink(dnevne_igrice_page_id()).'#katalog').'">Uredi omiljene →</a></div><div class="di-player-favorites" data-di-favorites>';
        $favorites=DI_Players::favorites($user);foreach(dnevne_igrice_games() as $game){if(in_array((string)$game['id'],$favorites,true))echo '<a class="di-favorite-pill" href="'.esc_url(dnevne_igrice_game_link($game['url'])).'">♡ '.esc_html($game['name']).'</a>';}
        if(!$favorites)echo '<div class="di-empty-favorites"><span aria-hidden="true">♡</span><div><strong>Tvoje igre na jednom mestu</strong><p>Dodaj omiljene srcem u katalogu. Čekaće te na svakom uređaju.</p></div></div>';
        echo '</div></section><section aria-labelledby="di-today-title"><div class="di-player-heading"><div><p class="di-eyebrow">'.esc_html(wp_date('j. n. Y.',null,new DateTimeZone('Europe/Belgrade'))).'</p><h2 id="di-today-title">Tvoj današnji izbor</h2></div><span class="di-day-completion"><strong>'.$today_complete.' / '.count($games).'</strong> završeno</span></div><div class="di-player-grid">';
        foreach($games as $slug=>$game){$row=$today_rows[$slug];$complete=$row&&$row['points']!==null;$started=$row&&$row['started_at'];$status=$complete?'✓ Završeno':($started?'U toku':'Za danas');
            $detail=$complete?$row['points'].' / 100 poena':($started?$row['progress'].' / '.$row['total'].' koraka':'Novi dan, novi izazov.');
            echo '<article class="di-player-card'.($complete?' is-complete':'').'"><div class="di-game-head"><span class="di-game-symbol">'.self::game_icon($slug,$game).'</span><div><h3>'.esc_html($game['name']).'</h3><span class="di-game-category">'.esc_html(dnevne_igrice_categories()[$game['category']][0]??'Dnevna igra').'</span></div><span class="di-player-state">'.esc_html($status).'</span></div><p class="di-game-detail">'.esc_html($detail).'</p>';
            if($started&&!$complete)echo '<progress class="di-game-progress" max="'.max(1,(int)$row['total']).'" value="'.(int)$row['progress'].'" aria-label="Napredak u igri '.esc_attr($game['name']).'"></progress>';
            echo '<div class="di-game-actions"><a class="di-primary" href="'.esc_url($game['url']).'">'.($complete?'Pogledaj rezultat':($started?'Nastavi igru':'Zaigraj')).' <span aria-hidden="true">→</span></a><a href="'.esc_url(add_query_arg('igra',$slug,DI_Accounts::url('ranking'))).'">Rang-lista →</a></div></article>';
        }
        echo '</div></section><section aria-labelledby="di-history-title"><div class="di-player-heading"><h2 id="di-history-title">Tvoja istorija</h2></div>';
        $filter=sanitize_key($_GET['igra']??'');if(!isset($games[$filter]))$filter='';$page=max(1,min(10000,absint($_GET['istorija']??1)));
        echo '<form class="di-player-filters" method="get">';self::hidden_route();echo '<label>Izaberi igru <select name="igra"><option value="">Sve naše igre</option>';foreach($games as $slug=>$game)echo '<option value="'.esc_attr($slug).'" '.selected($slug,$filter,false).'>'.esc_html($game['name']).'</option>';echo '</select></label><button class="di-secondary">Prikaži</button></form>';
        $rows=DI_Players::history($user,26,($page-1)*25,$filter);$more=count($rows)>25;$rows=array_slice($rows,0,25);
        if(!$rows)echo '<p>Ovde će se pojaviti tvoje završene dnevne partije.</p>';else{echo '<div class="di-player-table"><table><thead><tr><th>Dan</th><th>Igra</th><th>Rezultat</th></tr></thead><tbody>';foreach($rows as $row)echo '<tr><td>'.esc_html($row['played_on']).'</td><th>'.esc_html($games[$row['game_key']]['name']??$row['game_key']).'</th><td>'.(int)$row['points'].' / 100</td></tr>';echo '</tbody></table></div>';}
        echo '<nav class="di-player-pagination" aria-label="Istorija partija">';if($page>1)echo '<a href="'.esc_url(add_query_arg(array('istorija'=>$page-1,'igra'=>$filter))).'">← Prethodne</a>';if($more)echo '<a href="'.esc_url(add_query_arg(array('istorija'=>$page+1,'igra'=>$filter))).'">Starije →</a>';echo '</nav></section>';
        if(class_exists('SND_Progress')){
            $geography=SND_Progress::summary($user);$has_progress=false;foreach($geography as $entry)if($entry['practice_count']||$entry['discovered'])$has_progress=true;
            if($has_progress){echo '<section><h2>Tvoje istraživanje Srbije</h2><p>Sačuvana vežbanja i upoznate teritorije ostaju deo tvog naloga.</p><div class="di-player-grid">';foreach($geography as $kind=>$entry){if(!$entry['practice_count']&&!$entry['discovered'])continue;$names=SND_Kinds::labels();echo '<article class="di-player-card"><h3>'.esc_html($names[$kind]).'</h3><p>Upoznate teritorije: '.count($entry['discovered']).' · Vežbanja: '.(int)$entry['practice_count'].'</p><a href="'.esc_url(SND_Site::url($kind)).'">Nastavi istraživanje →</a></article>';}echo '</div></section>';}
        }
        $profile=DI_Players::profile($user);
        echo '<section class="di-player-settings" id="di-profile-settings"><h2>Podešavanja naloga</h2><p>Profil i istoriju vidiš samo ti. Na rang-listama koristi se tvoj nadimak.</p><div class="di-account-settings-grid"><form data-di-profile><label for="di-nickname">Nadimak na rang-listama</label><input id="di-nickname" name="nickname" minlength="2" maxlength="32" value="'.esc_attr(DI_Players::alias($user)).'" required><label class="di-check"><input type="checkbox" name="hidden" value="1" '.checked(!empty($profile['hidden']),true,false).'> Sakrij me sa javnih rang-lista</label><button class="di-primary">Sačuvaj podešavanja</button><p role="status" data-di-profile-status></p></form>';
        if(DI_Google_Identity::enabled()){echo '<div class="di-google-settings">';DI_Google_Identity::render('link');echo '</div>';}
        echo '</div></section></div>';
    }
    public static function hidden_route() {
        if(!get_option('permalink_structure'))echo '<input type="hidden" name="page_id" value="'.get_queried_object_id().'">';
    }
    public static function game_icon($slug,$game) {
        $url='';
        if($slug==='trag-krune'&&function_exists('tk_asset'))$url=tk_asset('favicon.svg');
        elseif($slug==='vukov-vez')$url=plugins_url('vukov-vez/assets/favicon.png');
        elseif($slug==='oko-kustosa')$url=plugins_url('oko-kustosa/assets/favicon.png');
        elseif(isset($game['kind'])&&defined('SND_URL'))$url=SND_URL.'assets/icons/'.$game['kind'].'.png';
        return $url?'<img src="'.esc_url($url).'" alt="" width="32" height="32">':'<span aria-hidden="true">◈</span>';
    }
    public static function ranking() {
        $games=DI_Players::games();$slug=sanitize_key($_GET['igra']??'');if(!isset($games[$slug]))$slug=isset($games['trag-krune'])?'trag-krune':array_key_first($games);
        echo '<section class="di-player-ranking"><header class="di-ranking-heading"><div><p class="di-eyebrow">Malo znanja. Malo takmičenja.</p><h1>Rang-lista<span class="di-heading-dot">.</span></h1><p>Jedan dnevni izazov. Tvoje mesto među igračima.</p></div>';
        if(!$slug){echo '</header><p>Trenutno nema aktivnih igara.</p></section>';return;}
        echo '<a class="di-secondary" href="'.esc_url($games[$slug]['url']).'">Otvori igru →</a></header>';
        $period=in_array($_GET['period']??'',array('day','month','all'),true)?$_GET['period']:'day';$page=max(1,min(10000,absint($_GET['strana']??1)));
        echo '<div class="di-ranking-panel"><form class="di-player-filters">';self::hidden_route();echo '<label>Igra <select name="igra">';
        foreach($games as $key=>$game)echo '<option value="'.esc_attr($key).'" '.selected($slug,$key,false).'>'.esc_html($game['name']).'</option>';
        echo '</select></label><label>Period <select name="period">';foreach(array('day'=>'Danas','month'=>'Ovaj mesec','all'=>'Ukupno u sezoni') as $key=>$label)echo '<option value="'.$key.'" '.selected($period,$key,false).'>'.$label.'</option>';
        echo '</select></label><button class="di-primary">Prikaži listu</button></form>';
        $board=DI_Players::ranking($slug,$period,$page);
        echo '<div class="di-ranking-title"><span class="di-game-symbol">'.self::game_icon($slug,$games[$slug]).'</span><div><h2>'.esc_html($games[$slug]['name']).'</h2><p>'.esc_html(array('day'=>'Današnji rezultati','month'=>'Rezultati ovog meseca','all'=>'Rezultati u sezoni')[$period]).'</p></div><span class="di-ranking-count">'.(int)$board['count'].' '.((int)$board['count']===1?'igrač':'igrača').'</span></div>';
        if($board['mine'])echo '<div class="di-player-my-rank"><span class="di-my-rank-number">'.(int)$board['mine']['rank'].'.</span><div><span>Tvoje mesto na listi</span><strong>'.esc_html(DI_Players::alias(get_current_user_id())).'</strong></div><p><strong>'.(int)$board['mine']['points'].'</strong><span>poena</span></p></div>';
        if(!$board['rows'])echo '<div class="di-ranking-empty"><span aria-hidden="true">◈</span><h3>Prvi potez je tvoj.</h3><p>Još nema rezultata za ovaj izbor. Završi dnevni izazov i upiši svoj rezultat.</p><a class="di-primary" href="'.esc_url($games[$slug]['url']).'">Zaigraj →</a></div>';
        else {
            echo '<div class="di-player-table"><table><thead><tr><th>Mesto</th><th>Igrač</th><th>Poeni</th><th>Dana</th><th>Prosek</th></tr></thead><tbody>';
            foreach($board['rows'] as $row){
                $average=number_format($row['average'],1,',','.');
                echo '<tr'.($row['me']?' class="is-me"':'').'><td><span class="di-rank-position'.($row['rank']<=3?' is-podium':'').'">'.$row['rank'].'.</span></td><th><div class="di-rank-player"><span class="di-rank-avatar" aria-hidden="true">'.esc_html(wp_html_excerpt($row['nickname'],1,'')).'</span><div><span>'.esc_html($row['nickname']).($row['me']?' <small>Ti</small>':'').'</span><span class="di-rank-meta">'.$row['days'].' '.($row['days']%10===1&&$row['days']%100!==11?'dan':'dana').' · prosek '.esc_html($average).'</span></div></div></th><td class="di-ranking-points">'.$row['points'].'</td><td>'.$row['days'].'</td><td>'.esc_html($average).'</td></tr>';
            }
            echo '</tbody></table></div>';
        }
        echo '<nav class="di-player-pagination" aria-label="Stranice rang-liste">';if($page>1)echo '<a href="'.esc_url(add_query_arg('strana',$page-1)).'">← Prethodna</a>';if($page*25<$board['count'])echo '<a href="'.esc_url(add_query_arg('strana',$page+1)).'">Sledeća →</a>';
        echo '</nav></div><p class="di-ranking-note">Jednaki poeni znače deljeno mesto. Vežbanje i test partije ne ulaze u listu. Novi dnevni izazov stiže u ponoć po vremenu u Srbiji.</p></section>';
    }
}
