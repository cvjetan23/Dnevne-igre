<?php
defined('ABSPATH') || exit;

final class TK_Content {
    const OPTION = 'tk_ruler_bank';

    public static function install() {
        if (get_option(self::OPTION, null) === null) {
            add_option(self::OPTION, self::bundled(), '', false);
        }
    }

    private static function bundled() {
        $facts = require __DIR__ . '/ruler-facts.php';
        $records = array();
        foreach (require __DIR__ . '/rulers.php' as $ruler) {
            $key = 'bundled-' . pathinfo($ruler['image'], PATHINFO_FILENAME);
            $ruler['source_url'] = self::commons_url($ruler['source']);
            $ruler['fact'] = $facts[$ruler['image']] ?? null;
            $ruler['attachment'] = 0;
            unset($ruler['source']);
            $records[$key] = array('active'=>true, 'revision'=>1, 'ruler'=>$ruler);
        }
        return $records;
    }

    public static function records() {
        $stored = get_option(self::OPTION, null);
        return is_array($stored) ? $stored : self::bundled();
    }

    public static function commons_url($filename) {
        return 'https://commons.wikimedia.org/wiki/File:' . rawurlencode(str_replace(' ', '_', $filename));
    }

    public static function portrait_url($ruler) {
        if (!empty($ruler['attachment'])) {
            return (string) wp_get_attachment_image_url($ruler['attachment'], 'full');
        }
        return empty($ruler['image']) ? '' : tk_asset('portreti/' . $ruler['image']);
    }

    private static function text($values, $key, $textarea = false) {
        $value = $values[$key] ?? '';
        if (!is_string($value)) {
            return '';
        }
        return $textarea ? sanitize_textarea_field($value) : sanitize_text_field($value);
    }

    private static function choices($values) {
        return array_map(static function ($index) use ($values) {
            return self::text($values, $index);
        }, array(0, 1, 2));
    }

    private static function url($values, $key) {
        $value = isset($values[$key]) && is_string($values[$key]) ? trim($values[$key]) : '';
        if (!preg_match('~^https?://~i', $value)) {
            return '';
        }
        $url = esc_url_raw($value, array('http', 'https'));
        $parts = wp_parse_url($url);
        return !empty($parts['host']) && in_array($parts['scheme'] ?? '', array('http','https'), true) ? $url : '';
    }

    public static function from_form($values, $bundled_image) {
        $questions = array();
        foreach ((array) ($values['questions'] ?? array()) as $question) {
            $question = (array) $question;
            $questions[] = array(
                self::text($question, 'prompt'), self::text($question, 'correct'),
                self::choices((array) ($question['decoys'] ?? array())), self::text($question, 'hint', true),
                self::text($question, 'detail', true),
            );
        }
        $fact_text = self::text($values, 'fact_text', true);
        $fact_url = self::url($values, 'fact_url');
        return array(
            'name'=>self::text($values, 'name'),
            'decoys'=>self::choices((array) ($values['decoys'] ?? array())),
            'image'=>$bundled_image,
            'attachment'=>is_scalar($values['attachment'] ?? null) ? absint($values['attachment']) : 0,
            'alt'=>self::text($values, 'alt', true),
            'source_url'=>self::url($values, 'source_url'),
            'credit'=>self::text($values, 'credit', true),
            'hint'=>self::text($values, 'hint', true),
            'detail'=>self::text($values, 'detail', true),
            'fact'=>$fact_text !== '' || $fact_url !== '' ? array('text'=>$fact_text, 'url'=>$fact_url) : null,
            'questions'=>$questions,
        );
    }

    private static function valid_choices($correct, $decoys) {
        $values = array_merge(array($correct), $decoys);
        $normalized = array_map(static function ($value) {
            $value = preg_replace('/\s+/u', ' ', trim($value));
            return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
        }, $values);
        return !in_array('', $normalized, true) && count(array_unique($normalized)) === 4;
    }

    public static function validate($ruler, $active, $form) {
        $errors = array();
        if ($ruler['name'] === '') {
            $errors[] = 'Unesi ime vladara.';
        }
        if ($ruler['attachment'] && !wp_attachment_is_image($ruler['attachment'])) {
            $errors[] = 'Izaberi sliku iz biblioteke medija.';
        }
        foreach (array('source_url'=>'izvora portreta', 'fact_url'=>'izvora zanimljivosti') as $key=>$label) {
            if (!empty($form[$key]) && self::url($form, $key) === '') {
                $errors[] = 'Unesi punu adresu ' . $label . ' koja počinje sa https:// ili http://.';
            }
        }
        if (!$active) {
            return $errors;
        }
        if (!self::portrait_url($ruler) || !$ruler['alt'] || !$ruler['source_url'] || !$ruler['credit']) {
            $errors[] = 'Za rotaciju su potrebni portret, opis slike, link do izvora i podaci o poreklu i licenci.';
        }
        if (!self::valid_choices($ruler['name'], $ruler['decoys'])) {
            $errors[] = 'Za prepoznavanje portreta unesi tri različita imena uz ime vladara.';
        }
        if (count($ruler['questions']) < TK_Daily::TOTAL - 1) {
            $errors[] = 'Dodaj najmanje četiri pitanja o vladaru.';
        }
        foreach ($ruler['questions'] as $index=>$question) {
            if (!$question[0] || !self::valid_choices($question[1], $question[2])) {
                $errors[] = sprintf('Pitanje %d treba da ima tekst i četiri različita odgovora.', $index + 1);
            }
        }
        if ($ruler['fact'] && (!$ruler['fact']['text'] || !$ruler['fact']['url'])) {
            $errors[] = 'Za zanimljivost unesi i tekst i link do izvora, ili ostavi oba polja prazna.';
        }
        return $errors;
    }

    public static function save($key, $revision, $ruler, $active) {
        global $wpdb;
        $stored = get_option(self::OPTION, null);
        if (!is_array($stored)) {
            return new WP_Error('tk_content_missing', 'Baza vladara trenutno nije dostupna.');
        }
        if ($key === '') {
            $key = wp_generate_uuid4();
        } elseif (!isset($stored[$key]) || (int) $stored[$key]['revision'] !== $revision) {
            return new WP_Error('tk_content_conflict', 'Ovaj unos je u međuvremenu izmenjen. Otvori poslednju verziju i proveri izmene.');
        }
        $next = $stored;
        $next[$key] = array('active'=>$active, 'revision'=>$revision + 1, 'ruler'=>$ruler);
        if (!array_filter(array_column($next, 'active'))) {
            return new WP_Error('tk_content_rotation', 'U rotaciji mora ostati bar jedan vladar da bi igra imala dnevni izazov.');
        }
        // Replace the bank only if it still matches the copy used for validation.
        $updated = $wpdb->query($wpdb->prepare(
            "UPDATE {$wpdb->options} SET option_value=%s WHERE option_name=%s AND option_value=%s",
            maybe_serialize($next), self::OPTION, maybe_serialize($stored)
        ));
        wp_cache_delete(self::OPTION, 'options');
        if ($updated !== 1) {
            return new WP_Error('tk_content_save', 'Izmene nisu upisane. Ponovo otvori editor i proveri sačuvane podatke.');
        }
        return $key;
    }

    public static function for_date($date) {
        $records = array_values(array_filter(self::records(), static function ($record) {
            return $record['active'];
        }));
        if (!$records) {
            return null;
        }
        $zone = new DateTimeZone('Europe/Belgrade');
        $elapsed = (int) (new DateTimeImmutable('2026-11-28', $zone))->diff(new DateTimeImmutable($date, $zone))->format('%r%a');
        $count = count($records);
        $index = (($elapsed % $count) + $count) % $count;
        $ruler = $records[$index]['ruler'];

        $pool = $ruler['questions'];
        $size = count($pool);
        $needed = TK_Daily::TOTAL - 1;
        if ($size < $needed) {
            return null;
        }
        $offset = intdiv($elapsed - $index, $count) * $needed;
        $offset = (($offset % $size) + $size) % $size;
        $ruler['questions'] = array_slice(array_merge($pool, $pool), $offset, $needed);
        $ruler['image_url'] = self::portrait_url($ruler);
        return $ruler;
    }
}
