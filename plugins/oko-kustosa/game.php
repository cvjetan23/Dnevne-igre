<?php
defined('ABSPATH') || exit;

final class OKO_Game {
    const ZONE = 'Europe/Belgrade';

    private static function data() {
        static $data;
        if ($data === null) {
            $data = json_decode(file_get_contents(__DIR__ . '/data/works.json'), true);
        }
        return $data;
    }

    public static function today() {
        return new DateTimeImmutable('today', new DateTimeZone(self::ZONE));
    }

    public static function round($date) {
        $data = self::data();
        $works = $data['works'];
        $offset = (int) (new DateTimeImmutable($data['start'], new DateTimeZone(self::ZONE)))->diff($date)->format('%r%a');
        $work = $works[($offset % count($works) + count($works)) % count($works)];
        $nearby = $works;
        $order = array_flip(array_column($works, 'id'));
        usort($nearby, static function ($a, $b) use ($work, $order) {
            return (abs($a['year'] - $work['year']) <=> abs($b['year'] - $work['year'])) ?: $order[$a['id']] <=> $order[$b['id']];
        });
        $motifs = array('Mrtva priroda', 'Sakralna arhitektura', 'Pejzaž', 'Gradski prizor', 'Morski pejzaž', 'Istorijska bitka', 'Portret', 'Enterijer');
        $excluded = array(
            'Autoportret' => array('Portret'),
            'Pejzaž' => array('Morski pejzaž'),
            'Gradski prizor' => array('Pejzaž', 'Sakralna arhitektura'),
            'Sakralna arhitektura' => array('Gradski prizor', 'Pejzaž', 'Sakralna arhitektura'),
            'Arhitektura' => array('Gradski prizor', 'Pejzaž', 'Sakralna arhitektura'),
        );
        $expected = array($work['title'], $work['artist'], $work['year'], ($work['style'] ?? '') ?: $work['motif']);
        $same_motif = array_filter($nearby, static function ($row) use ($work) { return $row['motif'] === $work['motif']; });
        $wrong = array(
            array_column(array_merge($same_motif, $nearby), 'title'),
            array_column($nearby, 'artist'),
            array(),
            ($work['styles'] ?? array()) ?: array_diff($motifs, $excluded[$work['motif']] ?? array()),
        );
        $prompts = array('Kako se zove slika?', 'Ko je naslikao ovo delo?', 'Kada je slika nastala?',
            !empty($work['style']) ? 'Kom umetničkom pravcu je slika najbliža?' : 'Koji je glavni motiv slike?');
        $labels = array('Naziv', 'Autor', 'Godina', !empty($work['style']) ? 'Pravac' : 'Motiv');
        $questions = array();
        foreach ($expected as $i => $answer) {
            $options = array();
            if ($i !== 2) {
                $values = array_merge(array($answer), array_slice(array_values(array_diff(array_unique($wrong[$i]), array($answer))), 0, 3));
                foreach ($values as $value => $label) {
                    $options[] = array('value' => substr(hash_hmac('sha256', $work['id'] . ':' . $offset . ':' . $i . ':' . $value, wp_salt('nonce')), 0, 20), 'label' => $label, 'legacy' => $value);
                }
                // Keep presentation deterministic while leaving correctness on the server.
                $keys = array();
                foreach ($options as $option) {
                    $keys[] = hash('sha256', $work['id'] . ':' . $offset . ':' . $i . ':' . $option['legacy']);
                }
                array_multisort($keys, SORT_ASC, $options);
            }
            $questions[] = array('label' => $labels[$i], 'prompt' => $prompts[$i], 'options' => $options);
        }
        return array('date' => $date->format('Y-m-d'), 'work' => $work, 'expected' => $expected, 'questions' => $questions);
    }

    public static function grade($round, $step, $guess) {
        $invalid = new WP_Error('oko_answer', 'Izaberi važeći odgovor.', array('status' => 400));
        if (!is_int($step) || $step < 0 || $step > 3) {
            return $invalid;
        }
        $expected = $round['expected'][$step];
        $stored = $selected = $guess;
        if ($step === 2) {
            if (!is_int($guess) || $guess < 1700 || $guess > (int) self::today()->format('Y')) {
                return $invalid;
            }
            $delta = abs($expected - $guess);
            $points = $delta <= 5 ? 25 : ($delta <= 15 ? 15 : ($delta <= 30 ? 5 : 0));
        } else {
            $match = null;
            foreach ($round['questions'][$step]['options'] as $option) {
                if ($option['value'] === $guess || $option['legacy'] === $guess) {
                    $match = $option;
                    break;
                }
            }
            if ($match === null) {
                return $invalid;
            }
            $selected = $match['label'];
            $stored = $match['legacy'];
            $points = $stored === 0 ? 25 : 0;
        }
        return array('points' => $points, 'expected' => $expected, 'selected' => $selected,
            'value' => $stored, 'correct' => $points === 25, 'exact' => $step !== 2 || $guess === $expected);
    }

    public static function register() {
        register_rest_route('oko-kustosa/v1', '/odgovor', array(
            'methods' => 'POST', 'permission_callback' => '__return_true', 'callback' => array(__CLASS__, 'answer'),
        ));
    }

    public static function answer($request) {
        $day = $request->get_param('day');
        $today = self::today();
        if (!in_array($day, array($today->format('Y-m-d'), $today->modify('-1 day')->format('Y-m-d')), true)) {
            return new WP_Error('oko_date', 'Osveži stranicu za umetninu dana.', array('status' => 400));
        }
        $round = self::round(new DateTimeImmutable($day, new DateTimeZone(self::ZONE)));
        $complete = $request->get_param('answers');
        if ($complete === null) {
            return self::grade($round, $request->get_param('step'), $request->get_param('guess'));
        }
        if (!is_array($complete) || array_keys($complete) !== array(0, 1, 2, 3)) {
            return new WP_Error('oko_result', 'Odgovori na sva četiri pitanja.', array('status' => 400));
        }
        $graded = array();
        foreach ($complete as $i => $value) {
            $grade = self::grade($round, $i, $value);
            if (is_wp_error($grade)) {
                return $grade;
            }
            $grade['label'] = $round['questions'][$i]['label'];
            $graded[] = $grade;
        }
        $work = $round['work'];
        $artists = require __DIR__ . '/data/artists.php';
        return array(
            'answers' => $graded,
            'score' => array_sum(array_column($graded, 'points')),
            'title' => $work['title'],
            'artist' => $work['artist'],
            'artist_bio' => $artists[$work['artist']] ?? null,
            'year' => $work['year'],
            'detail' => $work['detail'],
            'source' => $work['source'],
            'license' => $work['mark'] ? array('Public Domain Mark 1.0', 'https://creativecommons.org/publicdomain/mark/1.0/')
                : array('PD-Art', 'https://commons.wikimedia.org/wiki/Template:PD-Art'),
        );
    }
}
add_action('rest_api_init', array('OKO_Game', 'register'));
