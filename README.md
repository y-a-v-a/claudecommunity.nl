# claudecommunity.nl

Website for the Dutch Claude Community and its meetups: what is coming up, the
track record of every edition so far, and the ambassadors who organise them.

The site is plain PHP with MySQL, without a framework or build step, so it can
run on ordinary shared hosting (it will be hosted at [oni.nl](https://www.oni.nl)).
This repository contains the site and a Docker setup to run it locally.

## Requirements

- [Docker](https://docs.docker.com/get-docker/) with Compose v2 (Docker Desktop, OrbStack, or Docker Engine on Linux)
- `make` is optional; every shortcut is a thin wrapper around `docker compose`

## Quick start

```sh
git clone git@github.com:y-a-v-a/claudecommunity.nl.git
cd claudecommunity.nl
make setup
```

`make setup` starts the containers, creates the database tables and loads the
ambassadors and meetups. Without `make`:

```sh
docker compose up -d --build
docker compose exec web php bin/migrate.php
docker compose exec web php bin/migrate.php seed
```

Then open:

| What       | URL                   | Notes                                    |
| ---------- | --------------------- | ---------------------------------------- |
| Site       | http://localhost:8080 | serves `src/public`                      |
| phpMyAdmin | http://localhost:8088 | signed in as MySQL `root` automatically  |
| MySQL      | `127.0.0.1:3308`      | for desktop clients; credentials below   |

The first start takes a little longer: the PHP image is built and MySQL
initialises its data directory. Stop everything with `make down`; the database
stays in place.

## Pages

| Address                 | What it shows                                              |
| ----------------------- | ---------------------------------------------------------- |
| `/`                     | Introduction, upcoming meetups, recent ones, ambassadors   |
| `/meetups`              | Upcoming meetups and the full track record, per year       |
| `/meetups?city=…`       | The same, for one city                                     |
| `/meetups/{slug}`       | One meetup                                                 |
| `/ambassadors`          | All ambassadors                                            |
| `/ambassadors/{slug}`   | One ambassador, the meetups they hosted and spoke at       |
| `/about`                | What the community is and how to join in                   |
| `/meetups.ics`          | Calendar feed of upcoming meetups                          |
| `/sitemap.xml`          | Sitemap for search engines                                 |

## Data model

Two kinds of records and a link between them. The schema is in
[`src/database/migrations`](src/database/migrations).

**Meetup** (`meetups`)

| Column       | Meaning                                                                    |
| ------------ | -------------------------------------------------------------------------- |
| `slug`       | Address of the meetup page, for example `2026-10-29-amsterdam`             |
| `title`      | Name of the meetup                                                         |
| `location`   | Venue and street                                                           |
| `city`       | City; used for filtering and statistics                                    |
| `image`      | File name in `src/public/assets/meetups`, or empty for a generated poster  |
| `luma_url`   | The Luma event page                                                        |
| `starts_at`  | Date and start time, local time in Europe/Amsterdam                        |
| `ends_at`    | End time, optional                                                         |
| `summary`    | Short text                                                                 |

**Ambassador** (`ambassadors`)

| Column         | Meaning                                              |
| -------------- | ---------------------------------------------------- |
| `slug`         | Address of the ambassador page                       |
| `name`         | Full name                                            |
| `linkedin_url` | LinkedIn profile, optional                           |
| `discipline`   | Focus area, for example "Claude for Developers"      |
| `city`         | Home base                                            |

**Involvement** (`meetup_ambassador`) connects a meetup to the ambassadors
involved in it. `role` says what they did: `host` for the ambassadors who
organised the meetup, `speaker` for an ambassador who gave a talk at a meetup
someone else organised. Hosts get the credit: they are shown on the meetup
cards and the meetup counts towards their total. A guest speaker is listed
separately on the meetup page and on their own page. `position` sets the
order of the names.

Whether a meetup counts as upcoming or past follows from its date, so nothing
needs to be changed after an event has taken place.

### Adding or changing content

**All content lives in two SQL files in the repository.** There is no admin
screen and no CMS, and the database is never edited by hand: it is filled
from these files, locally by `make seed` and on the live site by every
`make deploy`.

| File | What is in it |
| --- | --- |
| [`src/database/seeds/001_ambassadors.sql`](src/database/seeds/001_ambassadors.sql) | the ambassadors |
| [`src/database/seeds/002_meetups.sql`](src/database/seeds/002_meetups.sql) | the meetups and, at the bottom, who hosted and who spoke at each |

The routine for any change to a text, date, link, person or meetup:

1. Edit the seed file.
2. `make seed`, and look at the result on http://localhost:8080.
3. `make check`, then commit.
4. `make deploy` to put it on the live site.

How the files behave:

- **Rows are matched on `slug`.** Running a seed again updates the existing
  row; it never duplicates one. Changing a slug therefore creates a new row
  and leaves the old one behind (see removing, below).
- **A new meetup** is one more tuple in the `INSERT INTO meetups` list, plus
  its slug in the host (and, if any, speaker) statements at the bottom of the
  file. A meetup without anyone linked to it shows no host.
- **Seeds never remove anything.** To delete a meetup or an ambassador, to take
  someone off a meetup or to rename a slug, remove it from the seed file *and*
  add a small numbered file with the `DELETE` to `src/database/migrations`, so
  the local and the live database both drop the row on the next
  `make migrate` or `make deploy`.
- **Changes made straight in a database do not last.** phpMyAdmin
  (http://localhost:8088) and `make mysql` are for looking around; the next
  seed overwrites whatever was changed there, and nothing reaches the live
  site that way.
- **Writing the SQL:** double a single quote inside a text (`A''DAM`), end
  every statement with a semicolon at the end of a line, and keep comments on
  lines of their own starting with `--`. The loader splits the file on those
  rules.
- **Images:** put a 16:10 picture (1280 × 800 works well, WebP or JPEG) in
  `src/public/assets/meetups` and store its file name in the `image` column.
  Meetups without an image get a generated poster with the city in stitched letters.

### Changing the schema

Add a new numbered `.sql` file to `src/database/migrations` and run
`make migrate`. Applied migrations are remembered in the `schema_migrations`
table, so each file runs once. Never edit a migration that has already been
applied somewhere; add a new one.

## Repository layout

```
.
├── compose.yaml              Docker Compose stack: web, db, phpmyadmin
├── docker/php/               PHP + Apache image, virtual host, dev php.ini
├── data/mysql/               MySQL data files (created on first start, git-ignored)
├── Makefile                  shortcuts, run `make` to list them
├── scripts/deploy.sh         upload to the hosting account (`make deploy`)
├── .claude/skills/           Claude Code skill for making artwork in the site's style
└── src/                      everything that gets deployed
    ├── public/               the web root, and the only directory served
    │   ├── index.php         front controller and routes
    │   ├── .htaccess         rewrites, security headers, caching
    │   └── assets/           css, fonts, images
    ├── app/                  PHP classes
    │   ├── Controller/       one method per page
    │   ├── Repository/       database queries
    │   ├── Model/            Meetup and Ambassador
    │   ├── Ascii/            stitched lettering and motifs, posters, the skyline
    │   ├── View/             template rendering
    │   └── Support/          config, database connection, router, helpers
    ├── templates/            page templates and partials
    ├── database/             migrations and seed data
    ├── bin/                  command line scripts: migrate.php, check.php, stitch.php
    └── config/               config.example.php for production
```

`./src` is mounted into the web container, so edits show up on the next page
load; no rebuild or restart needed.

### The database lives on the host

MySQL stores its files in `./data/mysql` through a bind mount, not inside the
container and not in a Docker-managed volume. Containers can be removed and
rebuilt freely without losing data. The directory is git-ignored.

To start again with an empty database:

```sh
make down
rm -rf data/mysql
make setup
```

## Design notes

The look borrows the warm paper-and-clay mood of Claude's own sites, while
staying clearly its own thing. All artwork on the site was drawn for it; it
uses no logo, mascot or other artwork of Claude or Anthropic. Compared with
anthropic.com and claude.com:

| | Anthropic and Claude | This site |
| --- | --- | --- |
| Page and ink | ivory `#faf9f5` on slate `#141413`, and the reverse on dark pages | a yellower paper `#f5f0e6` on `#1c1a17`, and the reverse in dark mode |
| Headings | Anthropic Serif, weight 400 to 500 | Fraunces, weight 500 |
| Body text | Anthropic Sans, 17px | Instrument Sans, 17px |
| Accent | clay | clay, plus Delft blue as a second accent |
| Shapes | soft pills and 8px rounded buttons | square corners, double borders, hard offset shadows |
| Identity | the Claude spark and wordmark | cross-stitched titles, tulips and a windmill; no Anthropic or Claude logo, mascot or terminal art |

- **Stitched lettering.** Page titles are built from x's, like the alphabet
  on a Dutch embroidery sampler (a *merklap*) or a line-printer banner. The
  alphabet is our own (`App\Ascii\SamplerFont`) and is drawn as SVG by
  `App\Ascii\Stitch` rather than printed as characters, so it looks
  identical on every device.
- **Motifs.** Tulips, a windmill and canal houses, stitched the same way
  (`App\Ascii\Motif`), appear in the header, the sampler on the home page,
  posters and the about page. The footer has a skyline typed in plain ASCII
  (`App\Ascii\Skyline`).
- **Making more of it.** `make stitch ARGS='…'` exports lettering and motifs
  as stand-alone SVG (run `make -s stitch` for the manual). The Claude Code
  skill in [`.claude/skills/cross-stitch`](.claude/skills/cross-stitch)
  describes the style and has scripts for PNGs and cover images; ask Claude
  Code for "a Luma cover for the Utrecht meetup" and it will use it.
- **What is deliberately absent.** Clawd (the Claude Code mascot), the Claude
  spark, the block-letter banner of the Claude Code terminal, and the word
  "Claude" set as artwork. The name only appears as ordinary text.
- **Readable text.** Body text is set in a sans-serif (Instrument Sans) and
  headings in a serif (Fraunces). Monospaced type (JetBrains Mono) is kept for
  small labels, dates and buttons.
- **Light and dark.** The site follows the visitor's system setting.
- **No JavaScript, no third parties.** Fonts are served from the site itself,
  there are no cookies and no trackers, and a strict Content-Security-Policy
  in `.htaccess` enforces this. One consequence: inline `style` attributes and
  `<style>`/`<script>` blocks do not work; put styling in `site.css`.

## Configuration

The stack works without any configuration. To change ports, versions or
credentials, copy `.env.example` to `.env` and edit it:

| Variable           | Default           | Purpose                                 |
| ------------------ | ----------------- | --------------------------------------- |
| `WEB_PORT`         | `8080`            | host port of the site                   |
| `PMA_PORT`         | `8088`            | host port of phpMyAdmin                 |
| `DB_PORT`          | `3308`            | host port of MySQL                      |
| `PHP_VERSION`      | `8.4`             | PHP version of the web image            |
| `MYSQL_VERSION`    | `8.4`             | MySQL image tag                         |
| `DB_NAME`          | `claudecommunity` | database name                           |
| `DB_USER`          | `claudecommunity` | database user                           |
| `DB_PASSWORD`      | `claudecommunity` | password of that user                   |
| `DB_ROOT_PASSWORD` | `root`            | MySQL root password                     |

All ports are bound to `127.0.0.1`, so nothing is reachable from the network.

- After changing `PHP_VERSION`, rebuild with `docker compose up -d --build`.
- The `DB_*` values are only applied when `data/mysql` is first created.
  Changing them later requires resetting the database as described above.

## Everyday commands

| Command        | What it does                                              |
| -------------- | --------------------------------------------------------- |
| `make setup`   | start the stack, create the tables, load the data         |
| `make up`      | build if needed and start the stack                       |
| `make down`    | stop the stack                                            |
| `make migrate` | apply new database migrations                             |
| `make seed`    | load or refresh the seed data                             |
| `make check`   | syntax-check the PHP and request every page of the site   |
| `make stitch`  | export stitched artwork, e.g. `ARGS='motif tulip'`        |
| `make logs`    | follow the logs of all containers                         |
| `make shell`   | open a shell in the web container                         |
| `make mysql`   | open a MySQL prompt on the development database           |
| `make dump`    | write a gzipped database dump to `./backups`              |
| `make deploy`  | upload the site to oni.nl and update its database         |

## Deployment

The site runs on shared hosting at oni.nl: Apache behind a Varnish proxy,
PHP 8.5 (FPM) and SSH access. Deploy with:

```sh
make deploy
```

This uploads the working tree with `rsync` over SSH (so commit first, and run
`make check`), applies new migrations, reloads the seed data and then
requests every page of the live site. It is safe to repeat. See
[`scripts/deploy.sh`](scripts/deploy.sh); the destination can be overridden
with `DEPLOY_HOST`, `DEPLOY_PATH` and `SITE_URL`.

The hosting account has a fixed layout: `~/DOMAIN/HTML` is the web root and
the rest of `~/DOMAIN` is private. The deploy maps `src/` onto it:

```
~/DOMAIN/
├── HTML/                 contents of src/public (served)
├── public -> HTML        symlink, so the code finds its assets
├── app/ bin/ database/ templates/
├── config/config.php     database credentials; only exists on the server
└── logs/                 access.log and error.log, written by the host
```

### Configuration on the server

`~/DOMAIN/config/config.php` holds the database credentials from the oni.nl
control panel. The first deploy creates it from `config.example.php`; it is
never uploaded, overwritten or committed. To edit it:

```sh
ssh -t claudecommunitynl@ssh.oni.nl nano /shared/usr/claudecommunitynl/DOMAIN/config/config.php
```

Until its `db` section is filled in, the deploy stops after uploading and the
site answers "Back in a moment" (503).

### Good to know

- `.htaccess` redirects `www.` and plain http to `https://claudecommunity.nl`.
- Varnish may keep serving a page for a minute or two after a deploy.
- PHP errors on the live site end up in `~/DOMAIN/logs/error.log`.
- On another host: upload `src/`, point the document root at `public` (or
  mirror the layout above), create `config/config.php`, and run
  `php bin/migrate.php` and `php bin/migrate.php seed`. If every page returns
  a 500 right after uploading, the host probably does not allow `Options` in
  `.htaccess`; remove the `Options -Indexes` line.

Still open:

- Local development uses PHP 8.4 and MySQL 8.4; the server runs PHP 8.5. Set
  `PHP_VERSION` in `.env` to match if a difference ever shows up.
- An admin screen, so ambassadors can add their own meetups without touching
  the database.

## Credits

Meetup data comes from the public Luma event pages and from
[y-a-v-a/claude-code-meetup](https://github.com/y-a-v-a/claude-code-meetup).
Fonts are open source; see
[`src/public/assets/fonts/LICENSES.md`](src/public/assets/fonts/LICENSES.md).

This is an independent community project, not an official Anthropic website.
Claude is a trademark of Anthropic.
