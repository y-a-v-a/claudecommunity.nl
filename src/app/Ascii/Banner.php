<?php

declare(strict_types=1);

namespace App\Ascii;

/**
 * Draws block-letter text as an inline SVG.
 *
 * Terminal fonts render box-drawing characters differently on every platform
 * (gaps between rows, uneven widths), so instead of printing the characters
 * we draw them: full blocks become rectangles, the double-line "shadow"
 * characters become strokes. The result scales cleanly and looks the same
 * everywhere, while still being recognisably terminal art.
 */
final class Banner
{
    /** Width and height of one character cell in SVG units (terminal cells are about 1:2). */
    private const CELL_W = 10;
    private const CELL_H = 20;

    /** Positions of the two parallel strokes of a double line inside a cell. */
    private const X1 = 3.5;
    private const X2 = 6.5;
    private const Y1 = 8.0;
    private const Y2 = 12.0;

    /**
     * @param string $text One or more lines, separated by "\n".
     * @param string $class Extra CSS class for the <svg> element.
     * @param string $align 'left' or 'center', for lines of different width.
     * @param array{x: float, y: float, width: float, height: float}|null $box
     *        Position and size when the banner is placed inside another SVG;
     *        it is scaled to fit and centred in that box.
     * @param float $scale Multiplier for the natural size (one character is 10 x 20 pixels at scale 1).
     */
    public static function svg(string $text, string $class = '', string $align = 'left', ?array $box = null, float $scale = 1.0): string
    {
        $grid = self::grid($text, $align);
        $columns = max(array_map('mb_strlen', $grid) ?: [0]);
        $width = $columns * self::CELL_W;
        $height = count($grid) * self::CELL_H;

        [$fill, $lines] = self::paths($grid);

        $placement = $box === null
            ? sprintf('width="%d" height="%d"', (int) round($width * $scale), (int) round($height * $scale))
            : sprintf('x="%s" y="%s" width="%s" height="%s"', self::n($box['x']), self::n($box['y']), self::n($box['width']), self::n($box['height']));

        return sprintf(
            '<svg class="%s" viewBox="0 0 %d %d" %s aria-hidden="true" focusable="false">'
            . '<path class="banner__blocks" shape-rendering="crispEdges" d="%s"/>'
            . '<path class="banner__shadow" fill="none" stroke-width="1.5" stroke-linecap="square" d="%s"/>'
            . '</svg>',
            trim('banner ' . $class),
            $width,
            $height,
            $placement,
            $fill,
            $lines
        );
    }

    /**
     * The character grid for the given text: six rows per line of text, with
     * one empty row between lines.
     *
     * @return list<string>
     */
    private static function grid(string $text, string $align): array
    {
        $blocks = array_map(BlockFont::rows(...), explode("\n", $text));
        $widest = 0;
        foreach ($blocks as $rows) {
            $widest = max($widest, mb_strlen($rows[0]));
        }

        $grid = [];
        foreach ($blocks as $index => $rows) {
            if ($index > 0) {
                $grid[] = '';
            }
            $indent = $align === 'center' ? intdiv($widest - mb_strlen($rows[0]), 2) : 0;
            foreach ($rows as $row) {
                $grid[] = str_repeat(' ', $indent) . $row;
            }
        }

        return $grid;
    }

    /**
     * @param list<string> $grid
     * @return array{0: string, 1: string} Path data for the blocks and for the shadow strokes.
     */
    private static function paths(array $grid): array
    {
        $fill = '';
        $lines = '';

        foreach ($grid as $rowIndex => $row) {
            $y = $rowIndex * self::CELL_H;
            $runStart = null;
            $characters = mb_str_split($row);
            $characters[] = ' ';

            foreach ($characters as $column => $character) {
                $x = $column * self::CELL_W;

                // Merge neighbouring full blocks into one rectangle per run.
                if ($character === '█') {
                    $runStart ??= $x;
                    continue;
                }
                if ($runStart !== null) {
                    $fill .= self::rect($runStart, $y, $x - $runStart, self::CELL_H);
                    $runStart = null;
                }

                $fill .= match ($character) {
                    '▄' => self::rect($x, $y + self::CELL_H / 2, self::CELL_W, self::CELL_H / 2),
                    '▀' => self::rect($x, $y, self::CELL_W, self::CELL_H / 2),
                    default => '',
                };
                $lines .= self::strokes($character, $x, $y);
            }
        }

        return [$fill, $lines];
    }

    private static function rect(float $x, float $y, float $width, float $height): string
    {
        // A sliver of overlap downwards hides hairline seams between rows.
        return sprintf('M%s %sh%sv%sh-%sz', self::n($x), self::n($y), self::n($width), self::n($height + 0.4), self::n($width));
    }

    private static function strokes(string $character, float $x, float $y): string
    {
        $l = $x;
        $r = $x + self::CELL_W;
        $t = $y;
        $b = $y + self::CELL_H;
        $x1 = $x + self::X1;
        $x2 = $x + self::X2;
        $y1 = $y + self::Y1;
        $y2 = $y + self::Y2;

        $segments = match ($character) {
            '═' => [[$l, $y1, $r, $y1], [$l, $y2, $r, $y2]],
            '║' => [[$x1, $t, $x1, $b], [$x2, $t, $x2, $b]],
            '╔' => [[$x1, $b, $x1, $y1, $r, $y1], [$x2, $b, $x2, $y2, $r, $y2]],
            '╗' => [[$l, $y1, $x2, $y1, $x2, $b], [$l, $y2, $x1, $y2, $x1, $b]],
            '╚' => [[$x1, $t, $x1, $y2, $r, $y2], [$x2, $t, $x2, $y1, $r, $y1]],
            '╝' => [[$x2, $t, $x2, $y2, $l, $y2], [$x1, $t, $x1, $y1, $l, $y1]],
            default => [],
        };

        $path = '';
        foreach ($segments as $points) {
            $path .= 'M' . self::n($points[0]) . ' ' . self::n($points[1]);
            for ($i = 2, $count = count($points); $i < $count; $i += 2) {
                $path .= 'L' . self::n($points[$i]) . ' ' . self::n($points[$i + 1]);
            }
        }

        return $path;
    }

    private static function n(float $number): string
    {
        return rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.');
    }
}
