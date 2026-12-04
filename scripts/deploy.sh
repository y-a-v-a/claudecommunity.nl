#!/bin/sh
# Deploy the site to the shared hosting account at oni.nl (see `make deploy`).
#
# The account has a fixed layout: ~/DOMAIN/HTML is the web root and everything
# else in ~/DOMAIN is private. The contents of src/public go into HTML, the
# other directories of src/ go next to it, and a symlink named `public` points
# at HTML so the code finds its assets where it expects them:
#
#   ~/DOMAIN/HTML/         <- src/public/   (served)
#   ~/DOMAIN/public        -> HTML
#   ~/DOMAIN/app/          <- src/app/
#   ~/DOMAIN/bin/          <- src/bin/
#   ~/DOMAIN/config/       <- src/config/   (config.php stays on the server)
#   ~/DOMAIN/database/     <- src/database/
#   ~/DOMAIN/templates/    <- src/templates/
#   ~/DOMAIN/logs/            the host's own access and error logs
#
# It uploads the working tree as it is, then applies new migrations and
# reloads the seed data. Safe to repeat.
#
#   DEPLOY_HOST   ssh destination        (default claudecommunitynl@ssh.oni.nl)
#   DEPLOY_PATH   directory on the host  (default /shared/usr/claudecommunitynl/DOMAIN;
#                 absolute, because an ssh session does not start in the home directory)
#   SITE_URL      address to check       (default https://claudecommunity.nl)

set -eu

host="${DEPLOY_HOST:-claudecommunitynl@ssh.oni.nl}"
path="${DEPLOY_PATH:-/shared/usr/claudecommunitynl/DOMAIN}"
url="${SITE_URL:-https://claudecommunity.nl}"

cd "$(dirname "$0")/../src"

echo "==> Uploading to $host:$path"
rsync -az --delete --exclude '.DS_Store' --exclude '/config/config.php' \
    app bin config database templates "$host:$path/"
rsync -az --delete --exclude '.DS_Store' public/ "$host:$path/HTML/"

echo "==> Finishing on the server"
# shellcheck disable=SC2087 # $path is meant to expand here, on this side
ssh "$host" sh -s <<EOF
set -eu
cd "$path"
ln -sfn HTML public

if [ ! -f config/config.php ]; then
    cp config/config.example.php config/config.php
    echo "Created $path/config/config.php from the example."
fi
chmod 600 config/config.php

if php -r '\$c = require "config/config.php"; exit((\$c["db"]["name"] ?? "") === "" ? 1 : 0);'; then
    php bin/migrate.php
    php bin/migrate.php seed
else
    echo
    echo "No database configured yet, so the tables were not created."
    echo "Fill in the db section of config/config.php on the server:"
    echo "    ssh -t $host nano $path/config/config.php"
    echo "and run this deploy again."
    exit 3
fi
EOF

echo "==> Checking $url"
ssh "$host" "cd '$path' && php bin/check.php '$url'"
