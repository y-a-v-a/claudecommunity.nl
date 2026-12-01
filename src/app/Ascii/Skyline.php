<?php

declare(strict_types=1);

namespace App\Ascii;

/**
 * A row of Dutch canal houses, a windmill, a cyclist and some tulips in plain
 * ASCII, for the footer. Built from small sprites placed side by side on a
 * common ground line, so adding or reordering buildings is easy. A windmill
 * between two tulip beds marks the middle.
 */
final class Skyline
{
    private const SPRITES = [
        'neck' => [
            '    _    ',
            '  _|^|_  ',
            ' |     | ',
            ' | [ ] | ',
            ' |     | ',
            ' | [ ] | ',
            ' |  _  | ',
            ' |_| |_| ',
        ],
        'step' => [
            '     _     ',
            '   _| |_   ',
            ' _|     |_ ',
            '|  []  [] |',
            '|         |',
            '|  []  [] |',
            '|    _    |',
            '|___| |___|',
        ],
        'point' => [
            '   /\   ',
            '  /  \  ',
            ' / [] \ ',
            ' |    | ',
            ' | [] | ',
            ' |    | ',
            ' |_[]_| ',
        ],
        'bell' => [
            '  .--.  ',
            ' /    \ ',
            '|  []  |',
            '|      |',
            '| [] []|',
            '|__||__|',
        ],
        'low' => [
            '  ______  ',
            ' /      \ ',
            '| []  [] |',
            '|___||___|',
        ],
        'mill' => [
            ' \     / ',
            '  \   /  ',
            '   \ /   ',
            '    X    ',
            '   / \   ',
            '  /___\  ',
            '  |   |  ',
            '  |_n_|  ',
        ],
        'bike' => [
            '   __o  ',
            ' _`\<,_ ',
            '(_)/ (_)',
        ],
        'tulips' => [
            ' @  @  @ ',
            ' |/ |/ |/',
        ],
        'tree' => [
            '  .-.  ',
            ' (   ) ',
            '  `|´  ',
            '   |   ',
        ],
        'gap' => ['   '],
        'wide' => ['        '],
    ];

    /** The middle of the scene. Its width has to be even, to stay centred. */
    private const CENTRE = ['gap', 'tulips', 'gap', 'mill', 'gap', 'tulips', 'gap', 'gap'];

    private const LEFT = [
        'step', 'neck', 'gap', 'tree', 'gap', 'bike', 'wide', 'low', 'point', 'bell', 'gap',
        'tulips', 'gap', 'mill', 'gap', 'tulips', 'gap', 'bell', 'neck', 'step', 'point', 'gap', 'tree', 'wide', 'bike',
    ];

    private const RIGHT = [
        'tree', 'gap', 'point', 'neck', 'low', 'step', 'gap', 'tree', 'wide', 'bike', 'gap',
        'bell', 'point', 'neck', 'gap', 'tulips', 'gap', 'mill', 'gap', 'low', 'step', 'neck', 'bell',
    ];

    /**
     * The whole scene as lines of text. Both halves are padded to the same
     * width, so the centre piece is exactly in the middle.
     */
    public static function text(): string
    {
        $height = max(array_map('count', self::SPRITES));
        $left = self::strip(self::LEFT, $height);
        $right = self::strip(self::RIGHT, $height);
        $centre = self::strip(self::CENTRE, $height);
        $half = max(mb_strlen($left[0]), mb_strlen($right[0]));

        $lines = [];
        for ($row = 0; $row < $height; $row++) {
            $lines[] = str_repeat(' ', $half - mb_strlen($left[$row])) . $left[$row]
                . $centre[$row]
                . $right[$row] . str_repeat(' ', $half - mb_strlen($right[$row]));
        }

        return implode("\n", $lines);
    }

    /**
     * Place sprites side by side, standing on the same ground line.
     *
     * @param list<string> $names
     * @return list<string> One string per row, all of equal width.
     */
    private static function strip(array $names, int $height): array
    {
        $lines = array_fill(0, $height, '');

        foreach ($names as $name) {
            $sprite = self::SPRITES[$name];
            $width = max(array_map('mb_strlen', $sprite));
            $offset = $height - count($sprite);

            for ($row = 0; $row < $height; $row++) {
                $content = $row >= $offset ? $sprite[$row - $offset] : '';
                $lines[$row] .= $content . str_repeat(' ', $width - mb_strlen($content));
            }
        }

        return $lines;
    }
}
