# claudecommunity.nl

Website for the Dutch Claude Community: meetups (upcoming and track record) and
the ambassadors who organise them. Plain PHP + MySQL on shared hosting at
oni.nl. See README.md for setup, pages, data model, deployment and layout.

## Constraints

- Target is shared hosting: no Composer, no framework, no Node, no build step,
  no long-running processes. Code must run on PHP 8.1+ with only the
  extensions installed in `docker/php/Dockerfile` (pdo_mysql, mysqli, intl).
- Only `src/public` is served. Application code, templates, config and SQL
  live next to it under `src/` and must stay out of the web root.
- A strict Content-Security-Policy (`src/public/.htaccess`) forbids inline
  styles, `<style>` blocks and all JavaScript. Styling goes in
  `src/public/assets/css/site.css`; SVG presentation is set through classes.
- Nothing is loaded from other domains: fonts are self-hosted, no trackers.
- Every dynamic value in a template goes through `e()`.
- Write the name as "Claude Community", both words capitalised, the way
  Anthropic does; never "Claude community" or "claude community".
- The site is in English (the meetups are too), with the odd Dutch touch.
  Code, comments, commits and documentation are English.
- Schema changes are new numbered files in `src/database/migrations`; never
  edit a migration that has already been applied. SQL must run on both
  MySQL 8 and MariaDB.

## Design

- Palette: warm paper, clay orange, Delft blue as the second accent. Light and
  dark themes via `prefers-color-scheme`, tokens at the top of `site.css`.
- ASCII is the theme, not the subject: page titles and pictures cross-stitched
  out of x's like an embroidery sampler (`App\Ascii\Stitch`, `Banner`,
  `Motif`), a typed skyline in the footer, small monospaced labels,
  double-line borders, hard offset shadows. Body text stays sans-serif.
- All artwork is our own. Never add Anthropic or Claude artwork: no Clawd
  mascot or anything resembling it, no Claude spark or star glyphs such as ✻,
  no logos or wordmarks, no block-letter banner in the style of the Claude
  Code terminal, and do not draw the word "Claude" as artwork (plain text
  only). New motifs should be Dutch or community themed.
- For any new visual asset (motif, lettering, poster, cover or social image)
  use the `cross-stitch` skill in `.claude/skills/cross-stitch`.
- The site must stay visibly a community project, not an Anthropic property;
  the footer disclaimer stays.

## Managing content

There is no admin screen or CMS. All content is SQL in the repository, and
the databases (local and live) are filled from it. A request to add, change
or remove a meetup, an ambassador, a text, a date or a link means editing
these files, never the database:

- `src/database/seeds/001_ambassadors.sql`: the ambassadors.
- `src/database/seeds/002_meetups.sql`: the meetups and, at the bottom, who
  was `host` and who was `speaker` at each (table `meetup_ambassador`).

Routine: edit the seed file, `make seed`, look at the page locally,
`make check`, commit, then `make deploy` for the live site (it uploads the
code, applies migrations and runs the seeds). Deploying and pushing are done
when the user asks for them.

- Rows are matched on `slug` and updated in place, so seeds are safe to
  repeat. A changed slug is a new row.
- Seeds never delete. Removing a meetup, an ambassador or a link, or renaming
  a slug, also needs a new numbered migration with the `DELETE`, so that both
  databases drop the row.
- Do not change data through phpMyAdmin, `make mysql` or SQL over SSH: the
  next seed overwrites it and the repository no longer tells the truth.
- `host` is for ambassadors who organised a meetup; an ambassador who only
  gave a talk at someone else's meetup is `speaker`. Hosts get the credit
  (cards, counts), so do not list someone as host of a meetup they did not
  organise.
- The loader in `src/bin/migrate.php` is a simple splitter: statements end
  with `;` at the end of a line, comments are whole lines starting with `--`,
  single quotes in text are doubled.

## Content and people

- Only list someone as an ambassador when a public source says they are one.
  Co-hosts and speakers are mentioned in a meetup's summary instead.
- Meetup texts are short summaries in our own words, based on the public Luma
  pages. Do not publish venue details that Luma only shows to registered guests.

## Working locally

- `make setup` starts everything: site on :8080, phpMyAdmin on :8088, MySQL on :3308.
- `make check` lints the PHP and requests every page; run it before committing.
- Look at pages in a browser at phone and desktop width, in light and dark,
  after changing templates or CSS.
- MySQL data is bind-mounted at `./data/mysql` (git-ignored). Never delete it
  without asking; it is the only copy of the local database.
