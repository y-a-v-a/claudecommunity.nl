# Stitched art on the site itself

## Where things live

| File | What it does |
| --- | --- |
| `src/app/Ascii/Stitch.php` | Draws grids as x's in SVG. Knows the thread codes. |
| `src/app/Ascii/SamplerFont.php` | The alphabet, seven rows high. |
| `src/app/Ascii/Banner.php` | Lettering: `Banner::svg('MEETUPS')`. |
| `src/app/Ascii/Motif.php` | The motifs (`MOTIFS`) and the home page sampler. |
| `src/app/Ascii/Poster.php` | Generated cover for meetups without an image. |
| `src/app/Ascii/Skyline.php` | The typed (not stitched) skyline in the footer. |
| `src/app/Ascii/Export.php` | Stand-alone SVG, themes, grid validation. |
| `src/bin/stitch.php` | The command line tool. |
| `src/public/assets/css/site.css` | Thread colours ("stitches" section) and sizes. |

## Using art in a template

```php
<?= Banner::svg('MEETUPS', 'page-head__banner') ?>          // lettering
<?= Banner::svg("DEN\nHAAG", '', 'center') ?>               // two lines, centred
<?= Motif::svg('tulip', 'empty__motif') ?>                  // decorative motif
<?= Motif::svg('mill', '', 'A windmill') ?>                 // with an accessible name
<?= Motif::sampler(2025) ?>                                 // the sampler
```

- Decorative art gets no label and is hidden from screen readers
  automatically. Stitched text must always have the same words as real text
  nearby: see `partials/page-head.php`, which pairs the banner with a
  visually hidden heading.
- Size is set in CSS on the class you pass, by `width`; height follows.
  Every stitched SVG has `max-width: 100%`.
- For small sizes raise the thread weight in CSS, as `.brand__mark` does:
  `stroke-width: 3.4`.
- No `style` attributes: the Content-Security-Policy blocks them.

## Colours

Thread colours are CSS custom properties, with light and dark values at the
top of `site.css`: `--thread`, `--delft`, `--ink`, `--tulip` (bloom) and
`--stem` (leaf). The classes `.stitch--thread` and so on apply them.

To recolour art in one context, override the stroke there, as posters do:

```css
.poster .stitch--thread { stroke: var(--p-thread); }
```

If a theme colour changes in `site.css`, change it in `Export::THEMES` and in
`templates/cover.css` of this skill too, so exports keep matching the site.

## Adding a motif

1. Draw and refine it as a draft (see drawing.md).
2. Add the grid to `MOTIFS` in `Motif.php`, under a short lowercase name.
3. `make -s stitch ARGS='lint'`, then render the contact sheet and look.
4. Use it with `Motif::svg('name', 'some-class')` and size that class in CSS.

A motif with moving parts needs layers; follow the windmill (`SAILS`,
`sailLayers()`, and the `.sails--a` / `.sails--b` rules with their
`prefers-reduced-motion` guard).

## Changing the sampler

`Motif::samplerLayers()` places bands and motifs by cell position on a
55-cell-wide cloth: border, greeting, a scene standing on the ground line at
row 30, the year, border. To swap a building or add a motif, edit the `$scene`
list (grid and x position); keep one empty column between neighbours and
check that the total stays within 55. After any change regenerate the social
card (formats.md) and look at the home page in light and dark.

## Posters

`Poster::svg()` builds an 800 x 500 SVG: label line, the city stitched and
scaled to fit a box, the date, a tulip. One of three colour schemes
(`paper`, `delft`, `ink`) is picked from the meetup's slug, so it is stable.
Scheme colours are the `--p-*` variables under "posters" in `site.css`. Long
city names shrink to fit; from about twelve letters they become thin, and a
real image is the better choice.

## The skyline is a different technique

The footer skyline is typed line art (`/ \ | _ [ ]`), not cross-stitch. It is
the only place for that technique; do not mix line characters into stitched
grids or add stitched pieces to the skyline.

## Checklist before committing

- `make check` passes (it includes the grid lint).
- Pages looked at in a browser: phone and desktop width, light and dark.
- No Anthropic or Claude artwork, no stitched "Claude" (SKILL.md, rules 1-2).
- If the sampler, heading or palette changed: social card regenerated.
