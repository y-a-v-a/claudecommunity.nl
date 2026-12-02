# The design language

## The idea

A Dutch community site for people who work with an AI model could have
looked like a terminal. It deliberately looks like a *merklap* instead: the
embroidery sampler on which Dutch children practised letters, numbers and
small pictures in cross-stitch, signed with a name and a year. That gives the
site typed-character art (an x is a keystroke) with a warm, hand-made, local
character, and it is unmistakably not Anthropic's own visual identity.

Three ingredients, in order of importance:

1. **Readable text.** Serif headings (Fraunces), sans-serif body (Instrument
   Sans), monospace only for small labels (JetBrains Mono). Stitching never
   carries information that is not also in real text.
2. **Stitched accents.** One stitched thing per view is usually enough: a
   page title, a poster, a motif next to an empty state. The art supports the
   page; it is not the subject.
3. **Paper and frames.** Warm paper background with a fine dot grid, double
   borders, hard offset shadows, square corners.

## Threads

Stitches come in five threads. In a grid each has a one-character code.

| Code | Thread | Used for | paper / linen | dark | delft |
| --- | --- | --- | --- | --- | --- |
| `r` | red thread | lettering, brick, anything "main" | `#b3492b` | `#e58a69` | `#f5f0e6` |
| `b` | blue | Delft blue: buildings, borders, second lines of text | `#1f3f93` | `#a9bcf5` | `#a9bcf5` |
| `#` | ink | outlines, sails, ground lines, dark details | `#1c1a17` | `#efe9dd` | `#f5f0e6` |
| `o` | bloom | flowers, hearts, doors, small highlights | `#c8334a` | `#e4576d` | `#f5a98d` |
| `g` | leaf | stems and leaves, nothing else | `#4d7c4a` | `#7fae7b` | `#a9c7a4` |

Cloth colours: paper `#f5f0e6`, linen `#ece5d6` (posters), dark `#171614`,
delft `#1f3f93`. The `mono` theme is black on white, for print and stamps.

How to use them:

- **Red thread is the default.** Lettering is red; a second line (a year, a
  subtitle) is blue. Avoid ink for lettering: it loses the sampler feeling.
- **Two or three threads per motif.** A tulip is bloom and leaf. A house is
  one main thread with a one-cell door in another. Five threads in one small
  picture looks like confetti.
- **Bloom is a spice.** Use it for the one thing that should catch the eye.
- **Leaf only for plants.** Green letters or green houses break the palette.
- Do not introduce new colours. If a drawing seems to need a sixth, redesign
  it with pattern (alternating cells, empty cells) instead.

## Composition

- **Ground things.** Buildings and plants stand on a common baseline; add a
  dashed ink ground line (`##.##.##.`) under a row of them.
- **Bands.** Samplers are built from horizontal bands: border, text, scene,
  text, border. Stack bands with two or three empty rows between them.
- **Borders** are repeating patterns three rows high, in blue. The zigzag of
  the home page sampler is the house border.
- **Symmetry.** Most sampler motifs are mirror-symmetric with an odd width,
  so there is a centre column. Asymmetry is for things that move (a bike, a
  boat) or lean (a windmill's sails).
- **Breathing room.** At least one empty cell between neighbours, one or two
  cells of padding around a stand-alone piece.
- **Frame it** when a stitched piece sits on a busy or dotted background:
  double border, `surface` fill, hard shadow, as on the home page.

## Subjects

Good subjects are Dutch, communal, or about meeting up: tulips, windmills,
canal houses and their gables (step, neck, bell, spout), bridges, bicycles,
boats, clogs, cheese, stroopwafels, coffee cups, herons, cows, lighthouses,
dykes, hearts, speech bubbles, chairs in a row, a stage, a calendar leaf, the
province or city a meetup is in (a skyline detail, a local landmark reduced to
its silhouette).

Avoid:

- anything of Anthropic's (see the rules in SKILL.md), and other companies'
  logos or characters;
- robots, brains, sparkles, chips and other stock "AI" imagery: the site is
  about people meeting, and those clichés fight the hand-made character;
- city coats of arms and flags drawn as such (Amsterdam's three crosses are
  an emblem with their own rules; a row of x's as texture is fine, three
  white x's on a black band on red is not);
- faces and realistic people; a figure is at most a few cells tall.

## Tone of the words

Stitched words are short and warm: a city, WELKOM, HOI, HALLO, TOT ZIENS,
DANK, ANNO 2025, PROOST, a number. Dutch is welcome here even though the site
is in English. Nine letters is the practical maximum for one line; split
longer names over two lines or use ordinary text.
