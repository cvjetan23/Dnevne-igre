<?php
defined('ABSPATH') || exit;

/** Author one detent per step. The same position, size and stroke drive the 3D rig. */
final class PK_Recipe {
    public static function concealed(array $puzzle, array $copy): array {
        $puzzle['version']++;
        $puzzle['construction']['enclosure'] = 'concealed';
        $puzzle['reviewed_on'] = '2026-12-08';
        return array_replace($puzzle, $copy);
    }

    public static function part(
        string $id, string $sr, string $en, string $type, array $position, array $size,
        int $stops, string $axis, float $stroke, ?array $pivot = null
    ): array {
        $motion = array('mode' => $type === 'slider' ? 'translate' : 'rotate', 'axis' => $axis, 'travel' => $stroke);
        if ($pivot !== null) {
            $motion['pivot'] = $pivot;
        }
        $actions = array();
        for ($from = 0; $from <= $stops; $from++) {
            foreach (array($from - 1, $from + 1) as $to) {
                if ($to >= 0 && $to <= $stops) {
                    $actions[] = array('id' => "$from-to-$to", 'from' => $from, 'to' => $to);
                }
            }
        }
        return array(
            'id' => $id, 'type' => $type, 'label' => array('sr' => $sr, 'en' => $en),
            'position' => $position, 'size' => $size, 'initial' => 0, 'max' => $stops,
            'actions' => $actions, 'visual' => array('motion' => $motion),
        );
    }

    /** Occupied detents hold the parts that physically bound their passage. */
    public static function holds(string $part, array $positions, array $requires): array {
        return array_map(static function ($position) use ($part, $requires) {
            return array('when' => array($part => $position), 'requires' => $requires);
        }, $positions);
    }

    /** Optional edge guard for a throat that is occupied between detents. */
    public static function crossing(array $part, int $first, int $second, array $requires): array {
        foreach ($part['actions'] as &$action) {
            if (min($action['from'], $action['to']) === $first && max($action['from'], $action['to']) === $second) {
                $action['requires'] = $requires;
            }
        }
        return $part;
    }

    public static function puzzle(
        string $id, string $shape, string $finish, string $treasure, array $copy, array $marks,
        array $parts, array $interlocks, array $win, array $sources
    ): array {
        return array_merge($copy, array(
            'schema' => 1, 'id' => $id, 'version' => 1, 'difficulty' => 'hard',
            'material' => in_array($finish, array('steel', 'copper'), true) ? 'brass' : 'wood',
            'construction' => array('shape' => $shape, 'finish' => $finish, 'treasure' => $treasure, 'marks' => $marks, 'assembly' => 'workbench-v1'),
            'parts' => $parts, 'interlocks' => $interlocks, 'win' => $win,
            'author' => 'Dnevne igre', 'license' => 'GPL-2.0-or-later', 'reviewed_on' => '2026-12-07',
            'fiction' => true, 'sources' => $sources,
        ));
    }
}
