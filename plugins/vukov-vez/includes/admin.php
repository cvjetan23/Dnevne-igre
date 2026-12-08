<?php
defined('ABSPATH') || exit;

final class VV_Admin {
    const CAP = 'manage_options';
    const TABS = array('words' => 'Reči', 'import' => 'Uvoz', 'daily' => 'Dnevne partije', 'stats' => 'Statistika', 'settings' => 'Podešavanja');
    const FIELDS = array(
        'id' => 'Stabilan ID', 'word_sr_latn' => 'Reč (latinica)', 'word_sr_cyrl' => 'Reč (ćirilica)',
        'definition_sr_latn' => 'Značenje', 'category' => 'Kategorija', 'difficulty' => 'Težina (1–3)',
        'region' => 'Region', 'collision_group' => 'Grupa sličnih značenja', 'source_url' => 'URL izvora',
        'usage_note' => 'Napomena o upotrebi', 'example' => 'Primer', 'editorial_status' => 'Status',
    );
    const STATES = array('draft_review_required' => 'Čeka uredničku proveru', 'approved' => 'Odobreno', 'hidden' => 'Sakriveno');

    public static function menu() {
        add_menu_page('Vukov vez', 'Vukov vez', self::CAP, 'vukov-vez', array(__CLASS__, 'page'), 'dashicons-editor-spellcheck', 61);
    }

    private static function url($tab, $params = array()) {
        return add_query_arg(array('page' => 'vukov-vez', 'tab' => $tab) + $params, admin_url('admin.php'));
    }

    private static function input($name, $fallback = '') {
        $value = $_GET[$name] ?? $fallback;
        return is_string($value) ? sanitize_text_field(wp_unslash($value)) : $fallback;
    }

    private static function open_form($operation, $multipart = false) {
        printf('<form method="post" action="%s"%s><input type="hidden" name="action" value="vv_admin"><input type="hidden" name="operation" value="%s">',
            esc_url(admin_url('admin-post.php')), $multipart ? ' enctype="multipart/form-data"' : '', esc_attr($operation));
        wp_nonce_field('vv_admin_' . $operation);
    }

    private static function flash($message, $tab, $params = array(), $error = false) {
        set_transient('vv_admin_notice_' . get_current_user_id(), array($message, $error), 60);
        wp_safe_redirect(self::url($tab, $params));
        exit;
    }

    public static function save() {
        if (!current_user_can(self::CAP)) {
            wp_die('Nedovoljne dozvole.', '', array('response' => 403));
        }
        $post = wp_unslash($_POST);
        $operation = isset($post['operation']) && is_string($post['operation']) ? sanitize_key($post['operation']) : '';
        check_admin_referer('vv_admin_' . $operation);
        switch ($operation) {
            case 'word':
                $word = VV_Store::clean(is_array($post['word'] ?? null) ? $post['word'] : array());
                if (is_wp_error($word)) {
                    self::flash($word->get_error_message(), 'words', array('edit' => sanitize_key($post['original'] ?? '')), true);
                }
                if (!empty($post['original']) && $word['id'] !== $post['original']) {
                    self::flash('Stabilan ID postojeće reči se ne menja.', 'words', array('edit' => sanitize_key($post['original'])), true);
                }
                $saved = VV_Store::save_word($word);
                self::flash($saved === 'rejected' ? 'Reč nije sačuvana.' : 'Reč je sačuvana.', 'words', array('edit' => $word['id']), $saved === 'rejected');
                break;
            case 'import':
                $file = $_FILES['words_file'] ?? array();
                $entries = self::uploaded($file);
                if (is_wp_error($entries)) {
                    self::flash($entries->get_error_message(), 'import', array(), true);
                }
                $results = VV_Store::import($entries);
                self::flash(sprintf('Uvezeno %d, izmenjeno %d, nepromenjeno %d, odbijeno %d.',
                    $results['inserted'], $results['updated'], $results['unchanged'], $results['rejected']), 'import', array(), (bool) $results['rejected']);
                break;
            case 'schedule':
                $date = $post['day'] ?? '';
                if (!VV_Store::date_valid($date) || $date <= VV_Store::date()->format('Y-m-d')) {
                    self::flash('Možeš zakazati samo buduće datume.', 'daily', array(), true);
                }
                $ids = is_string($post['ids'] ?? null) ? preg_split('/[\s,]+/', trim($post['ids']), -1, PREG_SPLIT_NO_EMPTY) : array();
                $pool = VV_Store::words('approved');
                if ($ids) {
                    $by_id = array_column($pool, null, 'id');
                    $set = array();
                    foreach ($ids as $id) {
                        if (!isset($by_id[$id]) || !VV_Store::compatible($by_id[$id], $set)) {
                            self::flash('Upotrebi različite odobrene reči bez kolizije značenja.', 'daily', array('day' => $date), true);
                        }
                        $set[] = $by_id[$id];
                    }
                } else {
                    $set = VV_Store::pick($pool, $date, VV_Store::recent($date));
                }
                if (count($set) !== 10 || !VV_Store::store_day($date, $set, true)) {
                    self::flash('Za zakazivanje je potrebno deset odobrenih reči bez kolizije značenja.', 'daily', array('day' => $date), true);
                }
                self::flash('Izazov je zakazan.', 'daily', array('day' => $date));
                break;
            case 'settings':
                update_option('vv_3d', isset($post['vv_3d']), false);
                self::flash('Podešavanja su sačuvana.', 'settings');
                break;
        }
        wp_die('Nepoznata radnja.', '', array('response' => 400));
    }

    private static function uploaded($file) {
        if (empty($file['tmp_name']) || ($file['error'] ?? 1) !== UPLOAD_ERR_OK
            || $file['size'] > 2000000 || !is_uploaded_file($file['tmp_name'])) {
            return new WP_Error('vv_file', 'Izaberi JSON ili CSV datoteku do 2 MB.');
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext === 'json') {
            $raw = file_get_contents($file['tmp_name']);
            $json = json_decode(preg_replace('/^\xef\xbb\xbf/', '', $raw), true);
            $entries = $json['entries'] ?? $json['pairs'] ?? $json;
            return is_array($entries) ? $entries : new WP_Error('vv_json', 'JSON datoteka nije ispravna.');
        }
        if ($ext !== 'csv') {
            return new WP_Error('vv_ext', 'Podržani formati su JSON i CSV.');
        }
        $stream = fopen($file['tmp_name'], 'r');
        if (!$stream) {
            return new WP_Error('vv_csv', 'CSV datoteka nije čitljiva.');
        }
        $header = fgetcsv($stream, 0, ',', '"', '');
        if (!empty($header[0])) {
            $header[0] = preg_replace('/^\xef\xbb\xbf/', '', $header[0]);
        }
        if (!$header || !in_array('id', $header, true) || !in_array(VV_Store::DEFINITION, $header, true)) {
            fclose($stream);
            return new WP_Error('vv_csv', 'Nedostaju kolone id i definition_sr_latn.');
        }
        $entries = array();
        while (($row = fgetcsv($stream, 0, ',', '"', '')) !== false && count($entries) <= 1500) {
            if ($row === array(null)) {
                continue;
            }
            $entries[] = count($row) === count($header) ? array_combine($header, $row) : null;
        }
        fclose($stream);
        return $entries;
    }

    public static function page() {
        if (!current_user_can(self::CAP)) {
            return;
        }
        $tab = self::input('tab', 'words');
        if (!isset(self::TABS[$tab])) {
            $tab = 'words';
        }
        $pool = VV_Store::words();
        $counts = array_count_values(array_column($pool, 'editorial_status'));
        $approved = $counts['approved'] ?? 0;
        $ready = $approved >= 10 && (bool) VV_Store::pick(VV_Store::words('approved'), VV_Store::date()->format('Y-m-d'), array());
        echo '<div class="wrap"><h1>Vukov vez</h1>';
        $key = 'vv_admin_notice_' . get_current_user_id();
        $notice = get_transient($key);
        if ($notice) {
            delete_transient($key);
            printf('<div class="notice %s is-dismissible"><p>%s</p></div>', $notice[1] ? 'notice-error' : 'notice-success', esc_html($notice[0]));
        }
        if (!$ready) {
            printf('<div class="notice notice-warning"><p>Odobreno %d od %d reči. Za dnevni izazov potrebno je deset odobrenih reči sa različitim značenjima.</p></div>', $approved, count($pool));
        }
        echo '<nav class="nav-tab-wrapper" aria-label="Vukov vez">';
        foreach (self::TABS as $key => $title) {
            printf('<a class="nav-tab%s" href="%s"%s>%s</a>', $tab === $key ? ' nav-tab-active' : '', esc_url(self::url($key)),
                $tab === $key ? ' aria-current="page"' : '', esc_html($title));
        }
        echo '</nav>';
        switch ($tab) {
            case 'words':
                self::word_list($pool);
                break;
            case 'import':
                echo '<h2>Uvoz kandidata</h2><p>Uvezi UTF-8 JSON ili CSV sa stabilnim ID-jevima. Uvezeni kandidati čekaju proveru. Odobreni i sakriveni unosi se zadržavaju.</p>';
                self::open_form('import', true);
                echo '<p><label for="vv-file">Datoteka reči</label> <input type="file" name="words_file" id="vv-file" accept=".json,.csv" required></p>';
                submit_button('Uvezi');
                echo '</form>';
                break;
            case 'daily':
                self::daily_page();
                break;
            case 'stats':
                self::stats($counts);
                break;
            case 'settings':
                printf('<h2>Stranica igre</h2><p><a href="%s">Vukov vez</a> · <code>[vukov_vez]</code></p>', esc_url(vv_url()));
                echo '<p>Igra pamti partiju između poseta u istom pregledaču.</p>';
                self::open_form('settings');
                printf('<p><label><input type="checkbox" name="vv_3d" value="1"%s> Animacija povezivanja koncem</label></p>', checked(get_option('vv_3d', true), true, false));
                submit_button();
                echo '</form>';
                break;
        }
        echo '</div>';
    }

    private static function word_list($pool) {
        $selected = self::input('edit');
        if ($selected !== '') {
            $by_id = array_column($pool, null, 'id');
            self::editor($selected === 'new' ? array() : ($by_id[$selected] ?? array()), $pool);
            return;
        }
        $query = self::input('s');
        $status = self::input('status');
        $items = array_filter($pool, static function ($word) use ($query, $status) {
            if ($status && $status !== $word['editorial_status']) {
                return false;
            }
            $haystack = implode(' ', array($word['word_sr_latn'], $word['word_sr_cyrl'], $word[VV_Store::DEFINITION], $word['category'], $word['region']));
            return $query === '' || (function_exists('mb_stripos') ? mb_stripos($haystack, $query, 0, 'UTF-8') : stripos($haystack, $query)) !== false;
        });
        $total = count($items);
        $pages = max(1, (int) ceil($total / 25));
        $page = max(1, min($pages, (int) self::input('paged', '1')));
        printf('<p><a class="button button-primary" href="%s">Dodaj reč</a></p>', esc_url(self::url('words', array('edit' => 'new'))));
        echo '<form method="get"><input type="hidden" name="page" value="vukov-vez"><input type="hidden" name="tab" value="words">';
        printf('<label for="vv-search">Pretraži</label> <input type="search" id="vv-search" name="s" value="%s"> ', esc_attr($query));
        echo '<label for="vv-filter">Status</label> <select name="status" id="vv-filter"><option value="">Svi statusi</option>';
        foreach (self::STATES as $key => $label) {
            printf('<option value="%s"%s>%s</option>', esc_attr($key), selected($key, $status, false), esc_html($label));
        }
        echo '</select> <button class="button">Prikaži</button></form>';
        printf('<p>%d unosa</p>', $total);
        echo '<table class="widefat striped"><thead><tr><th>Reč</th><th>Značenje</th><th>Kategorija</th><th>Težina</th><th>Status</th></tr></thead><tbody>';
        foreach (array_slice($items, ($page - 1) * 25, 25) as $word) {
            printf('<tr><th scope="row"><a href="%s">%s</a></th><td>%s</td><td>%s</td><td>%d</td><td>%s</td></tr>',
                esc_url(self::url('words', array('edit' => $word['id']))), esc_html($word['word_sr_latn']),
                esc_html($word[VV_Store::DEFINITION]), esc_html($word['category']), $word['difficulty'], esc_html(self::STATES[$word['editorial_status']]));
        }
        echo '</tbody></table><p>';
        for ($index = 1; $index <= $pages; ++$index) {
            printf('<a class="button%s" href="%s"%s>%d</a> ', $index === $page ? ' button-primary' : '',
                esc_url(self::url('words', array('s' => $query, 'status' => $status, 'paged' => $index))),
                $index === $page ? ' aria-current="page"' : '', $index);
        }
        echo '</p>';
    }

    private static function editor($word, $pool) {
        printf('<p><a href="%s">← Sve reči</a></p>', esc_url(self::url('words')));
        if ($word) {
            $matches = array_filter($pool, static function ($other) use ($word) {
                return $word['id'] !== $other['id'] && VV_Store::collision($word, $other);
            });
            if ($matches) {
                printf('<div class="notice notice-warning inline"><p>Proveri slične unose: %s</p></div>', esc_html(implode(', ', array_column($matches, 'word_sr_latn'))));
            }
        }
        self::open_form('word');
        printf('<input type="hidden" name="original" value="%s">', esc_attr($word['id'] ?? ''));
        echo '<table class="form-table"><tbody>';
        foreach (self::FIELDS as $field => $label) {
            $value = $word[$field] ?? '';
            printf('<tr><th scope="row"><label for="vv-%s">%s</label></th><td>', esc_attr($field), esc_html($label));
            if ($field === 'editorial_status') {
                echo '<select name="word[editorial_status]" id="vv-editorial_status">';
                foreach (self::STATES as $key => $name) {
                    printf('<option value="%s"%s>%s</option>', esc_attr($key), selected($key, $value, false), esc_html($name));
                }
                echo '</select>';
            } elseif (in_array($field, array(VV_Store::DEFINITION, 'usage_note', 'example'), true)) {
                printf('<textarea class="large-text" rows="3" name="word[%1$s]" id="vv-%1$s"%2$s>%3$s</textarea>',
                    esc_attr($field), $field === VV_Store::DEFINITION ? ' required' : '', esc_textarea($value));
            } else {
                $type = $field === 'difficulty' ? 'number' : ($field === 'source_url' ? 'url' : 'text');
                printf('<input class="regular-text" type="%s" name="word[%s]" id="vv-%s" value="%s"%s%s%s>',
                    esc_attr($type), esc_attr($field), esc_attr($field), esc_attr($value),
                    $field === 'difficulty' ? ' min="1" max="3"' : '',
                    $field === 'id' && $word ? ' readonly' : '',
                    in_array($field, array('id', 'word_sr_latn', 'difficulty'), true) ? ' required' : '');
            }
            echo '</td></tr>';
        }
        echo '</tbody></table>';
        submit_button('Sačuvaj reč');
        echo '</form>';
    }

    private static function daily_page() {
        $date = self::input('day', VV_Store::date()->modify('tomorrow')->format('Y-m-d'));
        if (!VV_Store::date_valid($date)) {
            $date = VV_Store::date()->format('Y-m-d');
        }
        echo '<h2>Dnevne partije</h2>';
        printf('<form method="get"><input type="hidden" name="page" value="vukov-vez"><input type="hidden" name="tab" value="daily"><label for="vv-preview-day">Datum</label> <input id="vv-preview-day" name="day" type="date" value="%s" required> <button class="button">Prikaži izazov</button></form>', esc_attr($date));
        $replacement = VV_Store::replacement_snapshot($date);
        $snapshot = $replacement ?: VV_Store::snapshot($date);
        if ($replacement) {
            echo '<p>Izbor za nove partije. Započete partije koriste prvobitne reči.</p>';
        }
        if ($snapshot) {
            echo '<ul>';
            foreach ($snapshot as $word) {
                printf('<li><code>%s</code> <strong>%s</strong> — %s</li>', esc_html($word['id']), esc_html($word['word_sr_latn']), esc_html($word[VV_Store::DEFINITION]));
            }
            echo '</ul>';
        } else {
            echo '<p>Za izabrani datum još nema sačuvanog izazova.</p>';
        }
        if ($date <= VV_Store::date()->format('Y-m-d')) {
            echo '<p>Tekući i prethodni izazovi su zaključani. Tekući izazov se automatski kreira pri prvoj poseti ako ima dovoljno odobrenih reči.</p>';
            return;
        }
        self::open_form('schedule');
        printf('<input type="hidden" name="day" value="%s">', esc_attr($date));
        echo '<p><label for="vv-ids">Deset ID-jeva odobrenih reči, razdvojenih zarezom ili novim redom. Prazno polje pokreće automatski izbor.</label></p>';
        printf('<textarea class="large-text" name="ids" id="vv-ids" rows="3">%s</textarea>', esc_textarea(implode(', ', array_column($snapshot, 'id'))));
        submit_button('Zakaži izazov');
        echo '</form>';
    }

    private static function stats($counts) {
        global $wpdb;
        $table = VV_Store::table('players');
        $stats = $wpdb->get_row("SELECT COUNT(*) started,COUNT(completed_at) completed,AVG(CASE WHEN revision * 10 > mistakes * 15 THEN revision * 10 - mistakes * 15 ELSE 0 END) average,COALESCE(SUM(mistakes),0) mistakes FROM $table", ARRAY_A);
        echo '<h2>Statistika</h2><ul>';
        printf('<li>Započeto: %d</li><li>Završeno: %d</li><li>Prosečni poeni: %s</li><li>Greške: %d</li>',
            $stats['started'], $stats['completed'], esc_html(number_format_i18n($stats['average'] ?? 0, 1)), $stats['mistakes']);
        foreach (self::STATES as $key => $label) {
            printf('<li>%s: %d</li>', esc_html($label), $counts[$key] ?? 0);
        }
        echo '</ul>';
    }
}
add_action('admin_menu', array('VV_Admin', 'menu'));
add_action('admin_post_vv_admin', array('VV_Admin', 'save'));
