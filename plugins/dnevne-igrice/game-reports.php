<?php
defined('ABSPATH') || exit;

final class DI_Game_Reports {
    private static function number($value) {
        return number_format_i18n((int) $value);
    }

    private static function percent($finished, $started) {
        return $started ? number_format_i18n(100 * $finished / $started, 1) . '%' : '—';
    }

    private static function average($points, $scored) {
        return $scored ? number_format_i18n($points / $scored, 1) : '—';
    }

    private static function catalogue_ids($games) {
        $ids = array();
        foreach ($games as $slug=>$game) {
            $ids[$slug] = array('native-' . $slug);
        }
        foreach (dnevne_igrice_external_games() as $card) {
            $slug = DI_Game_Hub::match_url($card['url'], $games);
            if ($slug) { $ids[$slug][] = $card['id']; }
        }
        return $ids;
    }

    private static function totals($values) {
        echo '<dl class="di-admin-totals">';
        foreach ($values as $label=>$value) {
            printf('<div><dt>%s</dt><dd>%s</dd></div>', esc_html($label), esc_html($value));
        }
        echo '</dl>';
    }

    private static function coverage($days) {
        $since = get_option(DI_Game_Analytics::SINCE);
        $from = DI_Game_Stats::today()->modify('-' . ($days - 1) . ' days')->format('Y-m-d');
        if (!DI_Game_Analytics::ready()) {
            echo '<p class="di-admin-notice" role="status">Analitika se priprema. Osveži ovaj pregled za trenutak.</p>';
        } elseif ($since > $from) {
            echo '<p class="di-admin-explainer">' . esc_html(sprintf('Ujednačeni podaci dostupni su od %s', wp_date('j. n. Y.', strtotime($since . ' 12:00 UTC')))) . '</p>';
        }
    }

    public static function overview($games, $days) {
        $stats = DI_Game_Analytics::report($days);
        $catalogue_ids = self::catalogue_ids($games);
        $all_ids = $catalogue_ids ? array_merge(...array_values($catalogue_ids)) : array();
        $click_days = min($days, DI_Catalogue_Clicks::RETENTION_DAYS);
        $clicks = DI_Catalogue_Clicks::report(array_fill_keys($all_ids, true), $click_days)['games'];
        $active_stats = array_intersect_key($stats, $games);
        $starts = array_sum(array_column($active_stats, 'started'));
        $finishes = array_sum(array_column($active_stats, 'finished'));
        self::totals(array(
            'Otvaranja igara'=>self::number(array_sum(array_column($active_stats, 'openings'))),
            'Započete partije'=>self::number($starts),
            'Završene partije'=>self::number($finishes),
            'Stopa završavanja'=>self::percent($finishes, $starts),
        ));
        self::coverage($days);
        ?>
        <p class="di-admin-explainer">Početak se beleži kada server potvrdi prvi potez. Završeci pripadaju danu dnevnog izazova. Klikovi iz kataloga prikazani su za <?php echo esc_html($click_days === 1 ? 'danas' : 'poslednjih ' . $click_days . ' dana'); ?>.</p>
        <div class="di-admin-table-wrap" tabindex="0" role="region" aria-label="Analitika autorskih igara">
            <table class="di-admin-table di-analytics-table">
                <thead><tr><th scope="col">Igra</th><th scope="col">Klikovi</th><th scope="col">Otvaranja</th><th scope="col">Započete</th><th scope="col">Završene</th><th scope="col">Stopa</th><th scope="col">Status</th></tr></thead>
                <tbody>
                <?php foreach ($games as $slug=>$game) :
                    $row = $stats[$slug] ?? array();
                    $status = DI_Game_Hub::status($slug);
                    $count = 0;
                    foreach ($catalogue_ids[$slug] as $id) { $count += (int) ($clicks[$id]->clicks ?? 0); }
                    ?>
                    <tr>
                        <th scope="row"><a class="di-admin-game-name" href="<?php echo esc_url(DI_Game_Dashboard::game_url($slug, $days)); ?>"><?php echo esc_html($game['name']); ?></a></th>
                        <td><?php echo esc_html(self::number($count)); ?></td>
                        <td><?php echo esc_html(self::number($row['openings'] ?? 0)); ?></td>
                        <td><?php echo esc_html(self::number($row['started'] ?? 0)); ?></td>
                        <td><?php echo esc_html(self::number($row['finished'] ?? 0)); ?></td>
                        <td><?php echo esc_html(self::percent($row['finished'] ?? 0, $row['started'] ?? 0)); ?></td>
                        <td><span class="di-game-status" data-status="<?php echo esc_attr($status); ?>"><?php echo esc_html(DI_Game_Hub::STATUSES[$status]); ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$games) : ?><tr><td colspan="7">Nema registrovanih autorskih igara.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php self::previous_report($games, $days);
    }

    public static function game($slug, $game, $days) {
        $stats = DI_Game_Analytics::report($days, $slug)[$slug] ?? array();
        $started = $stats['started'] ?? 0;
        $finished = $stats['finished'] ?? 0;
        $click_days = min($days, DI_Catalogue_Clicks::RETENTION_DAYS);
        $ids = self::catalogue_ids(array($slug=>$game))[$slug];
        $clicks = DI_Catalogue_Clicks::report(array_fill_keys($ids, true), $click_days);
        $status = DI_Game_Hub::status($slug);
        ?>
        <section class="di-game-summary" aria-labelledby="di-game-title">
            <div>
                <h2 id="di-game-title"><?php echo esc_html($game['name']); ?></h2>
                <span class="di-game-status" data-status="<?php echo esc_attr($status); ?>"><?php echo esc_html(DI_Game_Hub::STATUSES[$status]); ?></span>
            </div>
            <nav aria-label="Prečice igre">
                <a class="button" href="#di-game-settings">Podešavanja</a>
                <?php if ($status === 'active') : ?><a class="button" href="<?php echo esc_url($game['url']); ?>" target="_blank" rel="noopener">Otvori igru</a><?php endif; ?>
            </nav>
        </section>
        <?php
        self::totals(array(
            'Klikovi iz kataloga'=>self::number($clicks['clicks']),
            'Pregledači iz kataloga'=>self::number($clicks['visitors']),
            'Otvaranja igre'=>self::number($stats['openings'] ?? 0),
            'Pregledači koji su otvorili igru'=>self::number($stats['browsers'] ?? 0),
            'Započete partije'=>self::number($started),
            'Završene partije'=>self::number($finished),
            'Bez završetka'=>self::number($started - $finished),
            'Stopa završavanja'=>self::percent($finished, $started),
            'Prosek poena / 100'=>self::average($stats['points'] ?? 0, $stats['scored'] ?? 0),
        ));
        if ($click_days < $days) {
            echo '<p class="di-admin-explainer">Klikovi i pregledači iz kataloga dostupni su za poslednjih 30 dana.</p>';
        }
        self::coverage($days);
        if (DI_Game_Analytics::ready()) {
            self::timeline($slug, $days);
        }
        self::previous_report(array($slug=>$game), $days);
    }

    private static function dates($days) {
        $today = DI_Game_Stats::today();
        $since = get_option(DI_Game_Analytics::SINCE);
        $dates = array();
        for ($date = $today->modify('-' . ($days - 1) . ' days'); $date <= $today; $date = $date->modify('+1 day')) {
            if ($date->format('Y-m-d') >= $since) { $dates[] = $date; }
        }
        return $dates;
    }

    private static function timeline($slug, $days) {
        $series = DI_Game_Analytics::report($days, $slug, true);
        $dates = self::dates($days);
        $peak = max(array_merge(array(0), array_column($series, 'started')));
        $export = wp_nonce_url(add_query_arg(array(
            'action'=>'di_game_analytics_export', 'game'=>$slug, 'days'=>$days,
        ), admin_url('admin-post.php')), 'di_game_analytics_export_' . $slug);
        ?>
        <section class="di-game-timeline" aria-labelledby="di-game-timeline-title">
            <div class="di-game-summary">
                <h2 id="di-game-timeline-title">Partije po danima</h2>
                <a class="button" href="<?php echo esc_url($export); ?>">Preuzmi CSV</a>
            </div>
            <?php if ($peak) : ?>
                <div aria-hidden="true" class="di-timeline-chart">
                    <?php foreach ($dates as $date) : $row = $series[$date->format('Y-m-d')] ?? array(); ?>
                        <div class="di-timeline-column" title="<?php echo esc_attr(sprintf('%s · %d započetih · %d završenih', $date->format('j. n.'), $row['started'] ?? 0, $row['finished'] ?? 0)); ?>">
                            <span style="--di-bar:<?php echo esc_attr((int) round(100 * ($row['started'] ?? 0) / $peak)); ?>%"></span>
                            <span style="--di-bar:<?php echo esc_attr((int) round(100 * ($row['finished'] ?? 0) / $peak)); ?>%"></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="di-timeline-period" aria-hidden="true"><span><?php echo esc_html(reset($dates)->format('j. n.')); ?></span><span><?php echo esc_html(end($dates)->format('j. n.')); ?></span></p>
                <p class="di-timeline-legend" aria-hidden="true"><span>Započete</span> <span>Završene</span></p>
            <?php else : ?>
                <p class="di-admin-explainer">Za izabrani period još nema započetih dnevnih partija.</p>
            <?php endif; ?>
            <details class="di-report-details">
                <summary>Podaci po danima</summary>
                <div class="di-admin-table-wrap" tabindex="0" role="region" aria-label="Dnevne brojke">
                    <table class="di-admin-table">
                        <thead><tr><th scope="col">Dan</th><th scope="col">Otvaranja</th><th scope="col">Pregledači</th><th scope="col">Započete</th><th scope="col">Završene</th><th scope="col">Stopa</th><th scope="col">Prosek / 100</th></tr></thead>
                        <tbody>
                            <?php foreach (array_reverse($dates) as $date) : $row = $series[$date->format('Y-m-d')] ?? array(); ?>
                                <tr><th scope="row"><?php echo esc_html($date->format('j. n. Y.')); ?></th>
                                <?php foreach (array('openings','browsers','started','finished') as $key) : ?><td><?php echo esc_html(self::number($row[$key] ?? 0)); ?></td><?php endforeach; ?>
                                <td><?php echo esc_html(self::percent($row['finished'] ?? 0, $row['started'] ?? 0)); ?></td>
                                <td><?php echo esc_html(self::average($row['points'] ?? 0, $row['scored'] ?? 0)); ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </details>
        </section>
        <?php
    }

    private static function previous_report($games, $days) {
        if (!$games) { return; }
        ?>
        <details class="di-report-details">
            <summary>Dosadašnji način merenja</summary>
            <p class="di-admin-explainer">Ove brojke koriste postojeće izvore svake igre i služe za poređenje sa ranijim izveštajima. U zavisnosti od igre, početak je mogao da znači ulazak u izazov ili prvi potez.</p>
            <div class="di-admin-table-wrap" tabindex="0" role="region" aria-label="Dosadašnja analitika">
                <table class="di-admin-table">
                    <thead><tr><th scope="col">Igra</th><th scope="col">Započete</th><th scope="col">Završene</th></tr></thead>
                    <tbody>
                    <?php $stats = DI_Game_Stats::all($days);
                    foreach ($games as $slug=>$game) : ?>
                        <tr><th scope="row"><?php echo esc_html($game['name']); ?></th><td><?php echo esc_html(self::number($stats[$slug]->started ?? 0)); ?></td><td><?php echo esc_html(self::number($stats[$slug]->finished ?? 0)); ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </details>
        <?php
    }

    public static function export() {
        if (!current_user_can('manage_options') || dnevne_igrice_is_legacy_site()) {
            wp_die('Nedovoljne dozvole.', '', array('response'=>403));
        }
        $slug = is_string($_GET['game'] ?? null) ? sanitize_key(wp_unslash($_GET['game'])) : '';
        check_admin_referer('di_game_analytics_export_' . $slug);
        if (!isset(DI_Game_Hub::games()[$slug]) || !DI_Game_Analytics::ready()) {
            wp_die('Podaci igre nisu dostupni.', '', array('response'=>404));
        }
        $days = DI_Game_Dashboard::period($_GET['days'] ?? null);
        $series = DI_Game_Analytics::report($days, $slug, true);
        nocache_headers();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $slug . '-analitika-' . $days . 'd.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, array('Datum','Otvaranja','Pregledači','Započete','Završene','Stopa završavanja (%)','Prosek poena'), ',', '"', '');
        foreach (self::dates($days) as $date) {
            $day = $date->format('Y-m-d');
            $row = $series[$day] ?? array();
            $started = $row['started'] ?? 0;
            $finished = $row['finished'] ?? 0;
            $scored = $row['scored'] ?? 0;
            fputcsv($out, array(
                $day, $row['openings'] ?? 0, $row['browsers'] ?? 0, $started, $finished,
                $started ? round(100 * $finished / $started, 1) : '',
                $scored ? round($row['points'] / $scored, 1) : '',
            ), ',', '"', '');
        }
        fclose($out);
        exit;
    }
}

add_action('admin_post_di_game_analytics_export', array('DI_Game_Reports','export'));
