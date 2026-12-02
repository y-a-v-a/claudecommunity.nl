<?php

declare(strict_types=1);

namespace App\Ascii;

/**
 * Turns stitched drawings into stand-alone SVG files, for use outside the
 * site: event covers, slides, stickers, print. On the site the colours come
 * from the stylesheet; a file on its own has to carry them itself, so the
 * classes are replaced by plain stroke attributes.
 *
 * Used by bin/stitch.php.
 */
final class Export
{
    /**
     * Thread colours per theme, matching the tokens and poster schemes in
     * site.css. 'bg' is the cloth the stitches sit on.
     */
    public const THEMES = [
        'paper' => ['bg' => '#f5f0e6', 'ink' => '#1c1a17', 'thread' => '#b3492b', 'blue' => '#1f3f93', 'bloom' => '#c8334a', 'leaf' => '#4d7c4a'],
        'linen' => ['bg' => '#ece5d6', 'ink' => '#1c1a17', 'thread' => '#b3492b', 'blue' => '#1f3f93', 'bloom' => '#c8334a', 'leaf' => '#4d7c4a'],
        'dark' => ['bg' => '#171614', 'ink' => '#efe9dd', 'thread' => '#e58a69', 'blue' => '#a9bcf5', 'bloom' => '#e4576d', 'leaf' => '#7fae7b'],
        'delft' => ['bg' => '#1f3f93', 'ink' => '#f5f0e6', 'thread' => '#f5f0e6', 'blue' => '#a9bcf5', 'bloom' => '#f5a98d', 'leaf' => '#a9c7a4'],
        'mono' => ['bg' => '#ffffff', 'ink' => '#000000', 'thread' => '#000000', 'blue' => '#000000', 'bloom' => '#000000', 'leaf' => '#000000'],
    ];

    /**
     * @param list<array{grid: list<string>, x?: int, y?: int, class?: string}> $layers
     * @param string $theme One of THEMES.
     * @param int $padding Empty cells around the drawing.
     * @param bool $background Paint the cloth colour behind the stitches; otherwise transparent.
     * @param int $cell Size of one cell in pixels in the exported file.
     * @param float $weight Thickness of the thread, where a cell is 10 wide. 2.3 is the
     *        site's default; use about 3 when a cell ends up smaller than 6 pixels.
     */
    public static function svg(array $layers, string $theme = 'paper', int $padding = 1, bool $background = false, int $cell = 10, float $weight = 2.3): string
    {
        $colours = self::THEMES[$theme] ?? throw new \InvalidArgumentException("Unknown theme '$theme'.");

        $columns = 0;
        $rows = 0;
        $content = '';
        foreach ($layers as $layer) {
            // A stand-alone file does not move: keep the first position of the sails only.
            if (str_contains($layer['class'] ?? '', 'sails--b')) {
                continue;
            }
            $x = $layer['x'] ?? 0;
            $y = $layer['y'] ?? 0;
            $columns = max($columns, $x + max(array_map('strlen', $layer['grid'])));
            $rows = max($rows, $y + count($layer['grid']));
            $content .= Stitch::group($layer['grid'], $x, $y);
        }

        foreach (Stitch::COLOURS as $name) {
            $content = str_replace('class="stitch stitch--' . $name . '"', 'stroke="' . $colours[$name] . '"', $content);
        }

        $width = ($columns + 2 * $padding) * Stitch::CELL;
        $height = ($rows + 2 * $padding) * Stitch::CELL;
        $offset = -$padding * Stitch::CELL;

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="%d %d %d %d" width="%d" height="%d" fill="none" stroke-width="%s" stroke-linecap="round">%s%s</svg>' . "\n",
            $offset,
            $offset,
            $width,
            $height,
            $width / Stitch::CELL * $cell,
            $height / Stitch::CELL * $cell,
            $weight,
            $background ? sprintf('<rect x="%d" y="%d" width="%d" height="%d" fill="%s"/>', $offset, $offset, $width, $height, $colours['bg']) : '',
            $content
        );
    }

    /**
     * Problems in a grid: rows of unequal width or unknown colour codes.
     *
     * @param list<string> $grid
     * @return list<string>
     */
    public static function problems(array $grid, string $name): array
    {
        $problems = [];
        if ($grid === []) {
            return ["$name: the grid is empty"];
        }

        $width = strlen($grid[0]);
        foreach ($grid as $index => $row) {
            if (strlen($row) !== $width) {
                $problems[] = sprintf('%s: row %d is %d cells wide, row 1 is %d', $name, $index + 1, strlen($row), $width);
            }
            $unknown = preg_replace('/[.' . preg_quote(implode('', array_keys(Stitch::COLOURS)), '/') . ']/', '', $row);
            if ($unknown !== '') {
                $problems[] = sprintf('%s: row %d has unknown code(s) "%s"', $name, $index + 1, $unknown);
            }
        }

        return $problems;
    }

    /**
     * A grid as coloured text for the terminal, to check a drawing quickly.
     *
     * @param list<string> $grid
     */
    public static function terminal(array $grid): string
    {
        $ansi = ['#' => '97', 'r' => '38;5;173', 'b' => '38;5;69', 'o' => '38;5;204', 'g' => '38;5;71'];
        $out = '';
        foreach ($grid as $row) {
            foreach (str_split($row) as $code) {
                $out .= isset($ansi[$code]) ? "\033[" . $ansi[$code] . "mx\033[0m" : ' ';
            }
            $out .= PHP_EOL;
        }

        return $out;
    }
}
