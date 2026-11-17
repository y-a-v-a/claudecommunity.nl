<?php

declare(strict_types=1);

namespace App\Ascii;

use App\Model\Meetup;

/**
 * A generated cover for meetups that have no image of their own: the city in
 * block letters, the date, and Clawd. Drawn as inline SVG in a 16:10 frame.
 */
final class Poster
{
    private const WIDTH = 800;
    private const HEIGHT = 500;

    /** Colour schemes, defined in the stylesheet as .poster--paper and so on. */
    private const VARIANTS = ['paper', 'delft', 'ink'];

    public static function svg(Meetup $meetup): string
    {
        // Derived from the slug: stable for a meetup, varied across a page of them.
        $variant = self::VARIANTS[crc32($meetup->slug) % count(self::VARIANTS)];

        $title = Banner::svg($meetup->city, 'poster__city', 'center', [
            'x' => 70,
            'y' => 150,
            'width' => self::WIDTH - 140,
            'height' => 150,
        ]);

        $clawd = Clawd::svg(
            $meetup->isUpcoming() ? 'wave' : 'idle',
            'poster__clawd',
            '',
            'x="604" y="342" width="126" height="84" preserveAspectRatio="xMidYMax meet"'
        );

        return sprintf(
            '<svg class="poster poster--%s" viewBox="0 0 %d %d" role="img" aria-label="%s">'
            . '<rect class="poster__bg" width="%d" height="%d"/>'
            . '<rect class="poster__grid" width="%d" height="%d" fill="url(#poster-dots-%s)"/>'
            . '<text class="poster__label" x="70" y="96">CLAUDE COMMUNITY NL</text>'
            . '<text class="poster__label poster__label--end" x="730" y="96" text-anchor="end">%s</text>'
            . '%s'
            . '<path class="poster__ground" d="M70 426H730" fill="none" stroke-width="2" stroke-dasharray="10 8"/>'
            . '<text class="poster__date" x="70" y="398">%s</text>'
            . '%s'
            . '</svg>',
            $variant,
            self::WIDTH,
            self::HEIGHT,
            e('Poster for the meetup in ' . $meetup->city . ' on ' . $meetup->startsAt->format('j F Y')),
            self::WIDTH,
            self::HEIGHT,
            self::WIDTH,
            self::HEIGHT,
            $variant,
            e('MEETUP ' . $meetup->startsAt->format('Y')),
            $title,
            e(mb_strtoupper($meetup->startsAt->format('D j M'))),
            $clawd
        );
    }

    /**
     * The dot patterns the posters use, one per colour scheme. Output once per
     * page, before the first poster. Each pattern carries its own colour class,
     * because pattern contents do not inherit styles from the poster using them.
     */
    public static function defs(): string
    {
        $patterns = '';
        foreach (self::VARIANTS as $variant) {
            $patterns .= sprintf(
                '<pattern id="poster-dots-%1$s" width="20" height="20" patternUnits="userSpaceOnUse">'
                . '<rect class="poster__dot poster__dot--%1$s" x="9" y="9" width="2" height="2"/></pattern>',
                $variant
            );
        }

        return '<svg class="poster-defs" width="0" height="0" aria-hidden="true" focusable="false"><defs>'
            . $patterns . '</defs></svg>';
    }
}
