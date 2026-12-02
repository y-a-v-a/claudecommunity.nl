---
name: cross-stitch
description: Create artwork in the cross-stitch style of claudecommunity.nl - stitched lettering, motifs (tulips, windmill, canal houses), samplers, meetup posters, cover and social images for Luma, LinkedIn or slides, favicons and stickers. Use when asked for a new image, banner, cover, poster, icon, illustration, motif, logo-like mark or any other visual asset for the site or for a Claude Community NL meetup, or when adding letters or pictures to the stitched set.
---

# Cross-stitch assets for Claude Community NL

Everything visual on claudecommunity.nl is drawn in one technique: a grid in
which every filled cell is an "x", like a Dutch embroidery sampler (a
*merklap*) typed on a keyboard. This skill is how new assets are made in that
style, for the site and for things around it (event covers, slides, print).

The work is always the same loop: **draw a grid as text, render it, look at
it, adjust.** The tools do the rendering; your job is the drawing and the eye.

## Rules that are not negotiable

1. **Only our own artwork.** Never draw, trace or imitate Anthropic's or
   Claude's artwork: no Clawd mascot or pixel creature resembling it, no
   Claude spark or star-burst glyphs (`✻ ✳ ✶ *` used as a mark), no logos or
   wordmarks, no block-letter banner in the style of the Claude Code terminal.
   When a request leans that way, propose a Dutch or community motif instead.
2. **"Claude" is text, never artwork.** Do not stitch the word "Claude", and
   do not set it as a logo. Stitch the city, a greeting, a year, a number.
   In running text the programme is written "Claude Community", both words
   capitalised.
3. **Stay in the technique.** One cell is one x. No outlines drawn as lines,
   no gradients, no filled pixels, no half cells. If something cannot be said
   in x's on a grid, it does not belong in a stitched asset.
4. **The site allows no inline styles and no JavaScript.** Artwork used in
   templates is coloured through CSS classes in `site.css`; stand-alone files
   carry their colours as attributes (the exporter does this).

## The tools

All commands run from the repository root, with the stack up (`make up`).

| What | Command |
| --- | --- |
| See what exists | `make -s stitch ARGS='list'` |
| Lettering as SVG | `make -s stitch ARGS='text "HALLO UTRECHT"' > hallo.svg` |
| One motif as SVG | `make -s stitch ARGS='motif tulip --theme=dark' > tulip.svg` |
| The sampler | `make -s stitch ARGS='sampler --year=2025 --greeting=WELKOM' > sampler.svg` |
| Render a draft grid | `make -s stitch ARGS='grid' < draft.txt > draft.svg` |
| Quick look in the terminal | `make -s stitch ARGS='grid --ascii' < draft.txt` |
| Contact sheet of everything | `make -s stitch ARGS='sheet --background' > sheet.svg` |
| Validate all grids | `make -s stitch ARGS='lint'` (also part of `make check`) |
| SVG to PNG | `python3 .claude/skills/cross-stitch/scripts/svg2png.py in.svg out.png --width 1080` |
| Cover / social image | `python3 .claude/skills/cross-stitch/scripts/cover.py --title "..." --art sampler --out card.png` |

Options of `stitch`: `--theme=paper|linen|dark|delft|mono`, `--background`
(paint the cloth; default is transparent), `--padding=N` cells, `--cell=N`
pixels per cell, `--weight=N` thread thickness, `--code=r|b|#|o|g` (text
colour), `--align=center`. Run `make -s stitch` without arguments for the
manual. Both Python scripts explain themselves with `--help`.

Write drafts and exports to the scratchpad or a temporary directory, not into
the repository, unless the file is meant to be deployed.

## How to make something

Pick the path that matches the request. Details for each are in the
reference files; read the one you need.

- **A picture that does not exist yet** (a new motif, an icon, an
  illustration): read [reference/drawing.md](reference/drawing.md). Draw the
  grid in a text file, render, look at the PNG, iterate. When it is good and
  will be reused, add it to `MOTIFS` in `src/app/Ascii/Motif.php`.
- **An image for outside the site** (Luma cover, LinkedIn, slide, sticker,
  print): read [reference/formats.md](reference/formats.md) for sizes and
  ready-made commands. Most of these are one `cover.py` call.
- **Something on the site itself** (a motif in a template, a new poster
  variant, a missing letter): read [reference/site.md](reference/site.md)
  for where the code lives and how colours and sizes are set.
- **A judgement call about style** (colours, what goes with what, how much is
  too much): read [reference/design.md](reference/design.md).

## Always look at the result

Never hand over stitched art you have not seen rendered. A grid that reads
well as text can look wrong as x's: diagonals thin out, small gaps close up,
colours merge.

1. Render to PNG (`svg2png.py`, or `cover.py` for a composed image) and open
   it with the Read tool.
2. Check it at the size it will be used. A motif that works at 300 pixels can
   turn to mush at 32; raise `--weight` to about 3 or simplify the drawing.
3. Check it on every background it will meet: `paper`, `dark`, and `delft` if
   it goes on posters.
4. Compare with the contact sheet: does it look like it belongs to the same
   family, in size, density and colour?

Before committing changes to the site: `make check`, and look at the pages
involved at phone and desktop width, light and dark (see CLAUDE.md).

## Quick examples

A stitched city name for a slide, transparent, light threads for a dark slide:

```sh
make -s stitch ARGS='text "ROTTERDAM" --theme=dark --padding=0' > rotterdam.svg
python3 .claude/skills/cross-stitch/scripts/svg2png.py rotterdam.svg rotterdam.png --width 1600
```

A square Luma cover for a meetup:

```sh
python3 .claude/skills/cross-stitch/scripts/cover.py \
  --title "Claude Community Meetup #6" --kicker "Claude Community NL" \
  --meta "Thu 14 Jan / Utrecht" --art text:UTRECHT \
  --theme delft --size 1080x1080 --out utrecht-cover.png
```

A new motif, from idea to file:

```sh
cat > draft.txt <<'GRID'
..ooo..
.ooooo.
ooooooo
.ooooo.
..ooo..
...g...
...g.g.
...gg..
...g...
GRID
make -s stitch ARGS='grid --ascii' < draft.txt
make -s stitch ARGS='grid --background --padding=2' < draft.txt > draft.svg
python3 .claude/skills/cross-stitch/scripts/svg2png.py draft.svg draft.png --width 600
```

A starter file with the colour codes is in
[templates/drawing.txt](templates/drawing.txt).
