<?php

declare(strict_types=1);

namespace App\Ascii;

/**
 * Stitched lettering for page titles and posters, as an inline SVG.
 */
final class Banner
{
    /**
     * @param string $text One or more lines, separated by "\n".
     * @param string $class Extra CSS class for the <svg> element.
     * @param string $align 'left' or 'center', for lines of different width.
     * @param array{x: float, y: float, width: float, height: float}|null $box
     *        Position and size when the lettering is placed inside another
     *        SVG; it is scaled to fit and centred in that box.
     * @param string $code Colour code to stitch with (see Stitch::COLOURS).
     */
    public static function svg(string $text, string $class = '', string $align = 'left', ?array $box = null, string $code = 'r'): string
    {
        $grid = self::grid($text, $align, $code);
        $columns = max(array_map('strlen', $grid) ?: [1]);
        $rows = count($grid);

        $placement = $box === null
            ? sprintf('width="%d" height="%d"', $columns * Stitch::CELL, $rows * Stitch::CELL)
            : sprintf('x="%s" y="%s" width="%s" height="%s"', $box['x'], $box['y'], $box['width'], $box['height']);

        return Stitch::svg([['grid' => $grid]], $columns, $rows, trim('banner ' . $class), '', $placement);
    }

    /**
     * The cell grid for the given text: seven rows per line of text, with two
     * empty rows between lines.
     *
     * @return list<string>
     */
    public static function grid(string $text, string $align = 'left', string $code = 'r'): array
    {
        $blocks = array_map(static fn (string $line): array => SamplerFont::rows($line, $code), explode("\n", $text));
        $widest = max(array_map(static fn (array $rows): int => strlen($rows[0]), $blocks));

        $grid = [];
        foreach ($blocks as $index => $rows) {
            if ($index > 0) {
                array_push($grid, '', '');
            }
            $indent = $align === 'center' ? intdiv($widest - strlen($rows[0]), 2) : 0;
            foreach ($rows as $row) {
                $grid[] = str_repeat('.', $indent) . $row;
            }
        }

        return $grid;
    }
}
