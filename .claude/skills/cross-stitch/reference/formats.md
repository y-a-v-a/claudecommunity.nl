# Formats and recipes

Sizes below are sensible defaults; platforms change their recommendations, so
check the current guidance when it matters, and ask the user where the image
will be used if they did not say.

| Use | Size | Tool |
| --- | --- | --- |
| Link preview (Open Graph, LinkedIn, Slack) | 1200 x 630 | `cover.py` |
| Luma event cover | square, 1080 x 1080 | `cover.py --size 1080x1080` |
| LinkedIn or Instagram post | 1080 x 1080, or 1080 x 1350 portrait | `cover.py --size ...` |
| Slide (16:9) | 1920 x 1080 | `cover.py --size 1920x1080` |
| Meetup image on the site | 1280 x 800 (16:10), WebP or JPEG | `cover.py --size 1280x800`, then convert |
| Sticker, badge, avatar | square PNG, transparent | `stitch` + `svg2png.py` |
| Favicon | SVG, hand-made | see below |
| Print | SVG | `stitch --theme=mono` or `paper` |

## Cover images: cover.py

`cover.py` composes text and stitched art in the site's layout and fonts, by
rendering a temporary page through the local web server. The site must be
running.

```sh
python3 .claude/skills/cross-stitch/scripts/cover.py \
  --title "..."            # required; *word* becomes italic thread colour
  --kicker "..."           # small boxed label above the title
  --lead "..."             # one or two sentences under the title
  --meta "Thu 14 Jan / Utrecht"   # monospace line: date, place
  --art sampler|motif:NAME|text:WORD|file:PATH|none
  --theme paper|dark|delft
  --size 1200x630
  --out file.png
```

Choosing the art:

- `sampler` is the signature piece: use it for general community images.
  `--greeting` changes the word (nine letters at most), `--year` the year.
- `text:CITY` for a specific meetup: the city is the picture. Two lines with
  `text:DEN\nHAAG`.
- `motif:tulip`, `motif:mill`, ... for a quiet image where the title does
  the work.
- `file:draft.txt` for a drawing made for the occasion.
- `none` for text only.

Writing the text:

- Title: the name of the thing, six words or fewer. Emphasise at most one
  word with asterisks, and not the word "Claude".
- Kicker: `Claude Community NL` or `claudecommunity.nl`.
- Meta: day, date and city, in the site's short style: `Thu 14 Jan / Utrecht`.
- Lead: only on wide formats; leave it out on square ones when there is a
  meta line.

Themes: `paper` is the default and matches the site. `delft` is for
announcements that should stand out in a feed. `dark` suits slides.

Always open the result. Things to check: no text touching the edges, the
title not wrapping into more than three lines (shorten it, or the layout
shrinks titles over 34 characters by itself), art not overpowering the text.

### The site's own social card

`src/public/assets/img/social-card.png` is made with:

```sh
python3 .claude/skills/cross-stitch/scripts/cover.py \
  --title "The *Dutch* Claude Community" --kicker "claudecommunity.nl" \
  --lead "Meetups, talks and good company for everyone in the Netherlands who builds, works or tinkers with Claude." \
  --art sampler --year 2025 --out src/public/assets/img/social-card.png
```

Regenerate it when the heading, the sampler or the palette changes.

### A meetup image for the site

Meetups without an image already get a generated poster, so this is only
needed when something special is wanted.

```sh
python3 .claude/skills/cross-stitch/scripts/cover.py \
  --title "Claude Community Meetup #6" --meta "Thu 14 Jan / Utrecht" \
  --art text:UTRECHT --size 1280x800 --out utrecht.png
sips -s format jpeg -s formatOptions 85 utrecht.png \
  --out src/public/assets/meetups/2027-01-14-utrecht.jpg
```

Then delete `utrecht.png` and store the file name in the meetup's `image`
column (see the README).

## Loose artwork: stitch + svg2png.py

For a transparent piece to place in a slide deck, a document or another
design:

```sh
make -s stitch ARGS='motif tulip --padding=0' > tulip.svg
python3 .claude/skills/cross-stitch/scripts/svg2png.py tulip.svg tulip.png --width 800
```

- Pick the theme by the background it will sit on: `paper` threads for light
  backgrounds, `dark` threads for dark ones, `delft` for blue.
- `--background` paints the cloth; leave it out for transparency.
- `--cell=N` sets the pixel size of the SVG itself; `svg2png.py --width`
  overrides it for the PNG.
- For a sticker or avatar, add `--padding=2 --background` and a square grid.
- SVG is the better deliverable for print and for anything that will be
  scaled; hand over the PNG as well for convenience.

Thread weight by final size of one cell:

| Cell size in the final image | `--weight` |
| --- | --- |
| 8 pixels and up | 2.3 (default) |
| 5 to 8 pixels | 2.8 to 3 |
| under 5 pixels | 3.4, and consider a simpler drawing |

## Favicon

At 16 pixels crosses cannot be drawn, so the favicon
(`src/public/assets/img/favicon.svg`) is the one place where cells are solid
squares: the small tulip on a dark rounded square. Keep it hand-written, two
colours, on an even grid with `shape-rendering="crispEdges"`. If the mark
changes, redraw it there cell by cell.

## Print and merchandise

- Use SVG. `--theme=mono` gives pure black for one-colour print, stamps and
  engraving.
- Real embroidery: a grid file *is* a cross-stitch pattern. One cell is one
  stitch; the five threads map to five floss colours. Export with
  `--cell=20 --background` for a chart that is easy to count.
