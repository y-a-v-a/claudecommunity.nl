<?php

declare(strict_types=1);

namespace App\Ascii;

/**
 * The stitched pictures used around the site: tulips, a windmill, canal
 * houses, and the sampler on the home page that combines them. All of them
 * were drawn for this site, cell by cell, in the grids below.
 *
 * Colour codes are those of Stitch: "#" ink, "r" red thread, "b" blue,
 * "o" bloom, "g" leaf.
 */
final class Motif
{
    /**
     * Every motif by name. To add one, add its grid here; it is then available
     * through svg(), on the contact sheet and in bin/stitch.php.
     * The windmill is stored without its sails; the hub is at column 5, row 5.
     *
     * @var array<string, list<string>>
     */
    private const MOTIFS = [
        'tulip' => [
            'o..o..o',
            'oo.o.oo',
            'ooooooo',
            'ooooooo',
            '.ooooo.',
            '..ooo..',
            '...g...',
            'g..g..g',
            'gg.g.gg',
            '.ggggg.',
            '...g...',
        ],
        'sprig' => [
            'o.o.o',
            'ooooo',
            'ooooo',
            '.ooo.',
            '..g..',
            'g.g.g',
            '.ggg.',
        ],
        'mill' => [
            '...........',
            '...........',
            '...........',
            '...........',
            '...........',
            '....b.b....',
            '....bbb....',
            '....bbb....',
            '...bbbbb...',
            '...bbbbb...',
            '...bb.bb...',
            '..bbbbbbb..',
            '..bbbbbbb..',
            '..bbbbbbb..',
            '..bbb.bbb..',
            '..bbb.bbb..',
        ],
        'house-step' => [
            '....b....',
            '...bbb...',
            '...bbb...',
            '..bbbbb..',
            '..bbbbb..',
            '.bbbbbbb.',
            '.bbbbbbb.',
            'bbbbbbbbb',
            'bb.bbb.bb',
            'bb.bbb.bb',
            'bbbbbbbbb',
            'bb.bbb.bb',
            'bb.bbb.bb',
            'bbbbbbbbb',
            'bbbbobbbb',
            'bbbbobbbb',
        ],
        'house-point' => [
            '...r...',
            '..rrr..',
            '.rrrrr.',
            'rrrrrrr',
            'r.rrr.r',
            'r.rrr.r',
            'rrrrrrr',
            'r.rrr.r',
            'r.rrr.r',
            'rrrrrrr',
            'rrr#rrr',
            'rrr#rrr',
        ],
        'house-bell' => [
            '..###..',
            '.#####.',
            '#######',
            '#######',
            '#.###.#',
            '#######',
            '#.###.#',
            '#######',
            '###o###',
            '###o###',
        ],
        'bridge' => [
            '.#.#.#.#.#.#.#.#.#.#.#.',
            'rrrrrrrrrrrrrrrrrrrrrrr',
            'rrr...rrrr...rrrr...rrr',
            'rr.....rr.....rr.....rr',
            'rr.....rr.....rr.....rr',
            'bb.bb.bb.bb.bb.bb.bb.bb',
            '.bb.bb.bb.bb.bb.bb.bb.b',
        ],
        'heart' => [
            '.oo.oo.',
            'ooooooo',
            'ooooooo',
            '.ooooo.',
            '..ooo..',
            '...o...',
        ],
        'bubble' => [
            '.bbbbbbbbb.',
            'b.........b',
            'b.r.r.r.r.b',
            'b.........b',
            '.bbbbbbbbb.',
            '...bb......',
            '..bb.......',
            '..b........',
        ],
        'cup' => [
            '..r..r...',
            '.r..r....',
            '..r..r...',
            '.........',
            'bbbbbbb..',
            'bbbbbbbbb',
            'bbbbbbb.b',
            'bbbbbbbbb',
            '.bbbbb...',
            '#########',
        ],
        'crown' => [
            'o..o..o',
            '#.#.#.#',
            '#######',
            '#o#o#o#',
            '#######',
        ],
    ];

    /** Width of the home page sampler, in cells. */
    private const SAMPLER_WIDTH = 55;

    /** The sails in two positions, so the stylesheet can make them turn. */
    private const SAILS = [
        [
            '#.........#',
            '.#.......#.',
            '..#.....#..',
            '...#...#...',
            '....#.#....',
            '.....#.....',
            '....#.#....',
            '...#...#...',
            '..#.....#..',
            '.#.......#.',
            '#.........#',
        ],
        [
            '.....#.....',
            '.....#.....',
            '.....#.....',
            '.....#.....',
            '.....#.....',
            '###########',
            '.....#.....',
            '.....#.....',
            '.....#.....',
            '.....#.....',
            '.....#.....',
        ],
    ];

    /**
     * @return list<string> The names svg() accepts.
     */
    public static function names(): array
    {
        return array_keys(self::MOTIFS);
    }

    /**
     * The layers of a motif, for Stitch::svg(). The windmill gets its sails.
     *
     * @return list<array{grid: list<string>, x?: int, y?: int, class?: string}>
     */
    public static function layers(string $name): array
    {
        $grid = self::MOTIFS[$name] ?? throw new \InvalidArgumentException("Unknown motif '$name'.");

        return $name === 'mill' ? [['grid' => $grid], ...self::sailLayers(0, 0)] : [['grid' => $grid]];
    }

    /**
     * A single motif as an <svg> element.
     *
     * @param string $name One of names(), for example 'tulip', 'sprig' (a small tulip) or 'mill'.
     * @param string $class Extra CSS class for the <svg> element.
     * @param string $label Accessible name; empty marks the image as decorative.
     * @param string $placement Position and size attributes when nested in another SVG.
     */
    public static function svg(string $name = 'tulip', string $class = '', string $label = '', string $placement = ''): string
    {
        $layers = self::layers($name);
        $grid = $layers[0]['grid'];

        return Stitch::svg($layers, strlen($grid[0]), count($grid), trim('motif motif--' . $name . ' ' . $class), $label, $placement);
    }

    /**
     * The sampler on the home page: a greeting, a row of canal houses with a
     * windmill and tulips, and the year the meetups started, between two
     * border bands. Samplers are traditionally signed with a year.
     *
     * @param string $greeting The word on top; nine letters fit at most.
     */
    public static function sampler(?int $year = null, string $class = '', string $greeting = 'WELKOM'): string
    {
        $layers = self::samplerLayers($year, $greeting);
        $last = $layers[count($layers) - 1];

        return Stitch::svg($layers, self::SAMPLER_WIDTH, $last['y'] + count($last['grid']), trim('sampler ' . $class));
    }

    /**
     * @return list<array{grid: list<string>, x?: int, y?: int, class?: string}> The last layer is the bottom band.
     */
    public static function samplerLayers(?int $year = null, string $greeting = 'WELKOM'): array
    {
        $columns = self::SAMPLER_WIDTH;
        $ground = 30;

        $scene = [
            [self::MOTIFS['house-step'], 1],
            [self::MOTIFS['house-point'], 11],
            [self::MOTIFS['house-bell'], 19],
            [self::MOTIFS['mill'], 28],
            [self::MOTIFS['tulip'], 41],
            [self::MOTIFS['sprig'], 49],
        ];

        $layers = [
            ['grid' => self::band($columns), 'y' => 0],
            self::centred(Banner::grid($greeting), $columns, 5),
            ['grid' => [substr(str_repeat('##.', $columns), 0, $columns)], 'y' => $ground],
        ];
        foreach ($scene as [$grid, $x]) {
            $layers[] = ['grid' => $grid, 'x' => $x, 'y' => $ground - count($grid)];
        }
        array_push($layers, ...self::sailLayers(28, $ground - count(self::MOTIFS['mill'])));

        $bottom = $ground + 3;
        if ($year !== null) {
            $layers[] = self::centred(Banner::grid('ANNO ' . $year, 'left', 'b'), $columns, $bottom);
            $bottom += SamplerFont::HEIGHT + 3;
        }
        $layers[] = ['grid' => array_reverse(self::band($columns)), 'y' => $bottom];

        return $layers;
    }

    /**
     * A zigzag border band, three rows high.
     *
     * @return list<string>
     */
    private static function band(int $columns): array
    {
        $rows = ['', '', ''];
        for ($column = 0; $column < $columns; $column++) {
            $rows[0] .= $column % 4 === 2 ? 'b' : '.';
            $rows[1] .= $column % 2 === 1 ? 'b' : '.';
            $rows[2] .= $column % 4 === 0 ? 'b' : '.';
        }

        return $rows;
    }

    /**
     * @param list<string> $grid
     * @return array{grid: list<string>, x: int, y: int}
     */
    private static function centred(array $grid, int $columns, int $y): array
    {
        return ['grid' => $grid, 'x' => intdiv($columns - strlen($grid[0]), 2), 'y' => $y];
    }

    /**
     * @return list<array{grid: list<string>, x: int, y: int, class: string}>
     */
    private static function sailLayers(int $x, int $y): array
    {
        return [
            ['grid' => self::SAILS[0], 'x' => $x, 'y' => $y, 'class' => 'sails sails--a'],
            ['grid' => self::SAILS[1], 'x' => $x, 'y' => $y, 'class' => 'sails sails--b'],
        ];
    }
}
