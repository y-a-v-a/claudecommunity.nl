<?php

declare(strict_types=1);

namespace App\Ascii;

/**
 * Clawd, the little pixel creature from the Claude Code terminal, as SVG.
 *
 * In the CLI Clawd is built from quarter-block characters, which makes every
 * "pixel" half a character wide and half a character tall: twice as high as
 * it is wide. The same grid is used here: 18 columns by 5 rows, each pixel
 * 1 x 2 units. The eyes are holes, so the page background shows through.
 */
final class Clawd
{
    /** Columns per row: '#' is body, 'o' is an eye hole, anything else is empty. */
    private const BODY = [
        '   ############   ',
        '   ##o######o##   ',
        ' ################ ',
        '   ############   ',
        '    # #    # #    ',
    ];

    /**
     * @param string $pose  'idle', 'wave' (one arm up) or 'tulip' (holding a tulip).
     * @param string $class Extra CSS class for the <svg> element.
     * @param string $label Accessible name; empty marks the image as decorative.
     * @param string $placement Extra attributes (x, y, width, height) when nested in another SVG.
     */
    public static function svg(string $pose = 'idle', string $class = '', string $label = '', string $placement = ''): string
    {
        $rows = self::BODY;
        $extra = '';
        // Headroom above the body, in units, for a raised arm or a flower.
        $top = 0;

        if ($pose === 'wave') {
            // A forearm pointing straight up from the outstretched arm. It is a
            // separate group so the stylesheet can make it wave.
            $extra .= '<g class="clawd__arm">' . self::pixels([[16, 1], [16, 0]], 'clawd__body') . '</g>';
        }

        if ($pose === 'tulip') {
            // Held in the outstretched arm: a stem with one leaf, and a tulip (a cup with two petal tips).
            $top = -6;
            $extra .= self::pixels([[16, 1], [16, 0], [16, -1]], 'clawd__stem')
                . '<path class="clawd__stem" d="M17 0h1v1h-1z"/>'
                . '<path class="clawd__flower" d="M15 -5h3v3h-3zM15 -6h1v1h-1zM17 -6h1v1h-1z"/>';
        }

        $body = '';
        $eyes = '';
        foreach ($rows as $y => $row) {
            $runStart = null;
            foreach (str_split($row . ' ') as $x => $cell) {
                if ($cell === '#') {
                    $runStart ??= $x;
                    continue;
                }
                if ($runStart !== null) {
                    $body .= sprintf('M%d %dh%dv2h-%dz', $runStart, $y * 2, $x - $runStart, $x - $runStart);
                    $runStart = null;
                }
                if ($cell === 'o') {
                    // Eyelids: drawn in the body colour and only shown while blinking.
                    $eyes .= sprintf('<rect x="%d" y="%d" width="1" height="2"/>', $x, $y * 2);
                }
            }
        }

        $accessibility = $label === ''
            ? 'aria-hidden="true" focusable="false"'
            : 'role="img" aria-label="' . e($label) . '"';

        return sprintf(
            '<svg class="%s" viewBox="0 %d 18 %d" shape-rendering="crispEdges" %s %s>'
            . '<path class="clawd__body" d="%s"/><g class="clawd__lids">%s</g>%s</svg>',
            trim('clawd clawd--' . $pose . ' ' . $class),
            $top,
            10 - $top,
            $placement,
            $accessibility,
            $body,
            $eyes,
            $extra
        );
    }

    /**
     * @param list<array{0: int, 1: int}> $cells Column and row of each pixel; rows may be negative.
     */
    private static function pixels(array $cells, string $class): string
    {
        $path = '';
        foreach ($cells as [$x, $row]) {
            $path .= sprintf('M%d %dh1v2h-1z', $x, $row * 2);
        }

        return '<path class="' . $class . '" d="' . $path . '"/>';
    }
}
