<?php

declare(strict_types=1);

namespace App\Ascii;

/**
 * Draws character grids as cross-stitch: every filled cell becomes an "x".
 *
 * This is the site's own kind of ASCII art, somewhere between a line-printer
 * banner typed with the x key and a Dutch embroidery sampler (a "merklap").
 * The crosses are drawn as SVG strokes rather than printed as characters, so
 * they look the same on every device and scale cleanly.
 *
 * A grid is a list of rows. Each character is one cell: a colour code from
 * COLOURS, or anything else for an empty cell.
 */
final class Stitch
{
    /** Width and height of one cell in SVG units. */
    public const CELL = 10;

    /** Colour codes and the CSS class each one gets (see "stitches" in site.css). */
    private const COLOURS = [
        '#' => 'ink',
        'r' => 'thread',
        'b' => 'blue',
        'o' => 'bloom',
        'g' => 'leaf',
    ];

    /** How far a cross stays away from the edge of its cell. */
    private const INSET = 1.7;

    /**
     * A complete <svg> element for one or more layers.
     *
     * @param list<array{grid: list<string>, x?: int, y?: int, class?: string}> $layers
     *        Grids with their position in cells and an optional class for the group.
     * @param int $columns Width of the drawing in cells.
     * @param int $rows Height of the drawing in cells.
     * @param string $class CSS class for the <svg> element.
     * @param string $label Accessible name; empty marks the image as decorative.
     * @param string $placement Size attributes, or position and size when nested in another SVG.
     */
    public static function svg(array $layers, int $columns, int $rows, string $class = '', string $label = '', string $placement = ''): string
    {
        $accessibility = $label === ''
            ? 'aria-hidden="true" focusable="false"'
            : 'role="img" aria-label="' . e($label) . '"';

        $content = '';
        foreach ($layers as $layer) {
            $content .= self::group($layer['grid'], $layer['x'] ?? 0, $layer['y'] ?? 0, $layer['class'] ?? '');
        }

        return sprintf(
            '<svg class="%s" viewBox="0 0 %d %d" fill="none" stroke-width="2.3" stroke-linecap="round" %s %s>%s</svg>',
            trim('stitched ' . $class),
            $columns * self::CELL,
            $rows * self::CELL,
            $placement,
            $accessibility,
            $content
        );
    }

    /**
     * One grid as a group of paths, one path per colour.
     *
     * @param list<string> $grid
     */
    public static function group(array $grid, int $x = 0, int $y = 0, string $class = ''): string
    {
        $paths = [];
        $length = self::n(self::CELL - 2 * self::INSET);

        foreach ($grid as $rowIndex => $row) {
            foreach (str_split($row) as $column => $code) {
                if (!isset(self::COLOURS[$code])) {
                    continue;
                }
                // Two diagonals: top left to bottom right, then top right to bottom left.
                $paths[$code] = ($paths[$code] ?? '') . sprintf(
                    'M%s %sl%s %sm0-%sl-%s %s',
                    self::n(($x + $column) * self::CELL + self::INSET),
                    self::n(($y + $rowIndex) * self::CELL + self::INSET),
                    $length,
                    $length,
                    $length,
                    $length,
                    $length
                );
            }
        }

        $content = '';
        foreach ($paths as $code => $data) {
            $content .= '<path class="stitch stitch--' . self::COLOURS[$code] . '" d="' . $data . '"/>';
        }

        return $class === '' ? $content : '<g class="' . $class . '">' . $content . '</g>';
    }

    private static function n(float $number): string
    {
        return rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.');
    }
}
