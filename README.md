# claudecommunity.nl

Website for the Dutch Claude community and its events.

The site is plain PHP with MySQL, so it can run on ordinary shared hosting
(it will be hosted at [oni.nl](https://www.oni.nl)). This repository contains
the site source and a Docker setup to run it locally.

> **Status:** project skeleton. There is one placeholder page and no data
> model yet.

## Requirements

- [Docker](https://docs.docker.com/get-docker/) with Compose v2 (Docker Desktop, OrbStack, or Docker Engine on Linux)
- `make` is optional; every shortcut is a thin wrapper around `docker compose`

## Quick start

```sh
git clone git@github.com:y-a-v-a/claudecommunity.nl.git
cd claudecommunity.nl
docker compose up -d --build     # or: make up
```

Then open:

| What       | URL                   | Notes                                    |
| ---------- | --------------------- | ---------------------------------------- |
| Site       | http://localhost:8080 | serves `src/`                            |
| phpMyAdmin | http://localhost:8088 | signed in as MySQL `root` automatically  |
| MySQL      | `127.0.0.1:3308`      | for desktop clients; credentials below   |

The first start takes a little longer: the PHP image is built and MySQL
initialises its data directory. The placeholder page shows a small status
panel that confirms PHP can reach the database.

Stop everything with `docker compose down` (or `make down`). Your database
stays in place.

## Repository layout

```
.
├── compose.yaml          Docker Compose stack: web, db, phpmyadmin
├── docker/
│   └── php/
│       ├── Dockerfile    PHP + Apache image with the MySQL and intl extensions
│       └── php.ini       development PHP settings
├── src/                  the website; this is the web root
│   └── index.php
├── data/
│   └── mysql/            MySQL data files (created on first start, git-ignored)
├── .env.example          optional local overrides
└── Makefile              shortcuts, run `make` to list them
```

### `src/` is the web root

`./src` is mounted into the web container at `/var/www/html`. Edit a file,
refresh the browser; no rebuild or restart needed. Everything in `src/` is
publicly reachable, both locally and once deployed, so keep secrets and
anything that should not be served out of it.

### The database lives on the host

MySQL stores its files in `./data/mysql` through a bind mount, not inside the
container and not in a Docker-managed volume. Containers can be removed and
rebuilt freely without losing data. The directory is git-ignored.

To start again with an empty database:

```sh
docker compose down
rm -rf data/mysql
docker compose up -d
```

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

Two things to know:

- After changing `PHP_VERSION`, rebuild with `docker compose up -d --build`.
- The `DB_*` values are only applied when `data/mysql` is first created.
  Changing them later requires resetting the database as described above.

Inside the web container PHP receives its settings as environment variables:
`APP_ENV` (`dev`), `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` and
`DB_PASSWORD`. Read them with `getenv()`, as `src/index.php` does.

## Everyday commands

| Command      | What it does                                   |
| ------------ | ---------------------------------------------- |
| `make up`    | build if needed and start the stack            |
| `make down`  | stop the stack                                 |
| `make logs`  | follow the logs of all containers              |
| `make ps`    | show container status                          |
| `make shell` | open a shell in the web container              |
| `make mysql` | open a MySQL prompt on the development database |
| `make dump`  | write a gzipped database dump to `./backups`   |
| `make lint`  | syntax-check all PHP files in `src/`           |
| `make build` | rebuild the web image from scratch             |

## Deployment

Not set up yet. The intent is that the contents of `src/` are what gets
uploaded to the web root at the hosting provider. Still to be decided:

- **Versions.** The defaults here (PHP 8.4, MySQL 8.4) are a starting point
  and have not been checked against what oni.nl offers. Set `PHP_VERSION` and
  `MYSQL_VERSION` to match once the hosting package is known. If the host
  runs MariaDB, swap the `db` image in `compose.yaml` for `mariadb`.
- **Production configuration.** Locally the database credentials arrive as
  environment variables. Shared hosting usually has no such mechanism, so
  production will need something like a config file outside the web root.
- **Schema and migrations.** To be added together with the data model.
- **How files get there.** SFTP, Git-based deploy or a CI job.

## Contributing

Work happens on `main` for now. Run `make lint` before committing PHP changes.
