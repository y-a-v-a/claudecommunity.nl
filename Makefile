# Shortcuts for the Docker development stack. Run `make` to list them.

.DEFAULT_GOAL := help
.PHONY: help setup up down restart build logs ps shell mysql migrate seed dump lint check stitch deploy

help: ## Show this list
	@grep -E '^[a-z-]+:.*## ' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*## "} {sub(/:.*/, "", $$1); printf "  make %-9s %s\n", $$1, $$2}'

setup: up migrate seed ## First run: start the stack, create the tables, load the data

up: ## Build if needed and start the stack in the background
	docker compose up -d --build

down: ## Stop the stack (database data stays in ./data/mysql)
	docker compose down

restart: ## Restart all containers
	docker compose restart

build: ## Rebuild the web image from scratch
	docker compose build --pull --no-cache web

logs: ## Follow the logs of all containers
	docker compose logs -f

ps: ## Show container status
	docker compose ps

shell: ## Open a shell in the web container
	docker compose exec web bash

mysql: ## Open a MySQL prompt on the development database
	docker compose exec db sh -c 'mysql -u"$$MYSQL_USER" -p"$$MYSQL_PASSWORD" "$$MYSQL_DATABASE"'

migrate: ## Apply database migrations that have not run yet
	docker compose exec -T web php bin/migrate.php

seed: ## Load the ambassadors and meetups from src/database/seeds (safe to repeat)
	docker compose exec -T web php bin/migrate.php seed

dump: ## Write a database dump to ./backups
	@mkdir -p backups
	docker compose exec -T db sh -c 'mysqldump --no-tablespaces -u"$$MYSQL_USER" -p"$$MYSQL_PASSWORD" "$$MYSQL_DATABASE"' | gzip > backups/$$(date +%Y%m%d-%H%M%S).sql.gz
	@ls -1t backups | head -1

lint: ## Syntax-check all PHP files
	docker compose exec -T web sh -c 'fail=0; for f in $$(find . -name "*.php"); do out=$$(php -l "$$f" 2>&1) || { echo "$$out"; fail=1; }; done; exit $$fail'

check: lint ## Request every page of the running site and verify the answers
	docker compose exec -T web php bin/stitch.php lint
	docker compose exec -T web php bin/check.php

stitch: ## Export stitched artwork as SVG, e.g. make stitch ARGS='text "HALLO" --theme=dark' > hallo.svg
	@docker compose exec -T web php bin/stitch.php $(ARGS)

deploy: ## Upload the site to oni.nl, apply migrations and seeds, and check the live pages
	@sh scripts/deploy.sh
