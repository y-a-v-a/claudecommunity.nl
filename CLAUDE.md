# claudecommunity.nl

Website for the Dutch Claude community and its events. Plain PHP + MySQL,
destined for shared hosting at oni.nl. See README.md for setup and layout.

## Constraints

- Target is shared hosting: no long-running processes, no Node at runtime, no
  root access. Anything in `src/` must run on stock PHP with Apache.
- `src/` is the web root and is served publicly in full. No secrets, dumps or
  tooling in there.
- Only use PHP extensions that are installed in `docker/php/Dockerfile`, and
  only add extensions there that the production host also provides.
- Visitor-facing text is Dutch (`lang="nl"`). Code, comments, commits and
  documentation are English.
- No data model has been decided yet; do not introduce tables or an ORM
  without it being asked for.

## Working locally

- `make up` starts the stack: site on :8080, phpMyAdmin on :8088, MySQL on :3308.
- `make lint` syntax-checks PHP. Verify page changes with
  `curl -s http://localhost:8080/`.
- MySQL data is bind-mounted at `./data/mysql` (git-ignored). Never delete it
  without asking; it is the only copy of the local database.
