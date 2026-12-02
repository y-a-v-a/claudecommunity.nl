# Drawing on the grid

## The medium

- A drawing is a text file. Each character is a cell: `.` empty, or a thread
  code (`#` ink, `r` red, `b` blue, `o` bloom, `g` leaf). All rows are equally
  wide. Lines starting with `//` are comments.
- A cell is a square. Unlike terminal characters, cells are not taller than
  wide, so draw proportions as you see them in the text file *squashed to
  about half height*: a shape that looks square in your editor comes out
  noticeably wider than tall. Use `--ascii` for content checks only and a PNG
  for proportions.
- Each cell is drawn as an x that stays a little inside its cell. Neighbouring
  x's touch at the corners, so a filled area reads as a woven texture and a
  one-cell line reads as a row of crosses.

## Sizes that work

| Asset | Grid | Notes |
| --- | --- | --- |
| Mark, bullet, favicon-size motif | 5 x 7 up to 7 x 9 | two threads at most; test at 24 to 32 pixels with `--weight=3.4` |
| Motif | 7 x 9 up to 11 x 16 | the existing set: tulip 7 x 11, houses 7-9 wide, mill 11 x 16 |
| Scene, band of motifs | 40 to 60 wide | the home page sampler is 55 x 45 |
| Lettering | 7 high, 5 wide per letter, 1 between | fixed by `SamplerFont` |

Start small. If a motif does not read at 9 x 9, more cells rarely save it;
a clearer silhouette does.

## Technique

- **Silhouette first.** Fill the whole shape with one thread and render it.
  If you cannot tell what it is, fix the outline before adding any detail.
- **Windows are holes.** Details inside a filled shape are made by leaving
  cells empty (windows, the arch of a mill door), or by one cell in another
  thread (a door, the centre of a flower).
- **Steps make slopes.** A roof or a tulip's curve is a staircase: widen or
  narrow the row by one cell on each side per row (45 degrees) or per two
  rows (steeper). Keep the step size regular.
- **One-cell lines** work for stems, sails, masts and ground lines. Diagonal
  one-cell lines look lighter than straight ones, because the crosses only
  touch at their corners; use them for things that are light (sails, rays).
- **Curves** are suggested by cutting corners: drop the corner cells of a
  rectangle and it reads as round at small sizes.
- **Dashes and dots** (`##.##.`, `#.#.#.`) give texture: ground, water,
  brick, borders. Water is two offset rows of blue dashes.
- **Overlap by layering.** In code a drawing can have several layers; later
  ones are drawn over earlier ones (the mill's sails over its body). In a
  single draft file you only have one layer, so decide per cell.
- **Animation** on the site is two alternative layers that swap (see the
  mill's sails). Use it once per page at most, and only for something that
  really moves. Exports show the first position.

## The loop

1. Write the grid in a text file. Start from `templates/drawing.txt`.
2. `make -s stitch ARGS='grid --ascii' < draft.txt` to catch typos and uneven
   rows (the command reports them).
3. Render and look:
   ```sh
   make -s stitch ARGS='grid --background --padding=2' < draft.txt > draft.svg
   python3 .claude/skills/cross-stitch/scripts/svg2png.py draft.svg draft.png --width 600
   ```
   Open `draft.png` with the Read tool.
4. Judge it honestly. Would someone who has not been told what it is name it
   correctly? Does it sit comfortably next to the tulip and the mill on the
   contact sheet (`ARGS='sheet --background'`)?
5. Adjust and repeat. Three or four rounds is normal. Also render
   `--theme=dark`.
6. Show the user the PNG, and offer one or two variants when the choice is a
   matter of taste.

## Worked example: a bridge

Idea: an Amsterdam canal bridge with three arches.

First pass, silhouette only:

```
#######################
#######################
###...####...####...###
##.....##.....##.....##
##.....##.....##.....##
```

Rendered, it reads as a comb rather than a bridge: the deck is a heavy slab
and nothing says "canal". Second pass: brick in red thread, a railing of
dots on a thinner deck, and water underneath:

```
.#.#.#.#.#.#.#.#.#.#.#.
rrrrrrrrrrrrrrrrrrrrrrr
rrr...rrrr...rrrr...rrr
rr.....rr.....rr.....rr
rr.....rr.....rr.....rr
bb.bb.bb.bb.bb.bb.bb.bb
.bb.bb.bb.bb.bb.bb.bb.b
```

That is the pattern for every motif: block in, look, lighten, add one detail
in a second thread, look again.

## Common faults

| What you see | Cause | Fix |
| --- | --- | --- |
| A grey smudge at small sizes | too many cells for the size | smaller grid, or `--weight` up to 3 to 3.4 |
| Wider or flatter than intended | drawn by eye in a text editor | cells are square; add rows |
| Looks like pixel art | large solid areas, no holes | open windows, use dashes, keep areas under about 7 x 7 |
| Confetti | too many threads | two or three per motif |
| Wobbly slope | irregular steps | same step every row or every two rows |
| Letters and motif fight | same thread, no gap | another thread for one, and two empty rows between |
| Unknown code reported | a stray character or a tab | only `. # r b o g`, no spaces inside rows |

## Letters and digits

The alphabet (`src/app/Ascii/SamplerFont.php`) has A-Z, 0-9, space, and
`. - ! '`. Text is upper-cased and accents are dropped (`Zürich` becomes
`ZURICH`); anything else is left out, and the `text` command says so.

To add a character, add a glyph of exactly seven rows with `#` for stitches;
keep it five wide unless it is punctuation, match the stroke logic of its
neighbours (round letters have cut corners, diagonals step one cell per row),
then run the contact sheet and read a real word that contains it.
