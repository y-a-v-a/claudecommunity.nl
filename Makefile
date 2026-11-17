# Shortcuts for the Docker development stack. Run `make` to list them.

.DEFAULT_GOAL := help
.PHONY: help up down restart build logs ps shell mysql dump lint

help: ## Show this list
	@grep -E '^[a-z-]+:.*## ' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*## "} {printf "  make %-9s %s\n", $$1, $$2}'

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

dump: ## Write a database dump to ./backups
	@mkdir -p backups
	docker compose exec -T db sh -c 'mysqldump --no-tablespaces -u"$$MYSQL_USER" -p"$$MYSQL_PASSWORD" "$$MYSQL_DATABASE"' | gzip > backups/$$(date +%Y%m%d-%H%M%S).sql.gz
	@ls -1t backups | head -1

lint: ## Syntax-check all PHP files in src/
	docker compose exec -T web sh -c 'find . -name "*.php" -not -path "./vendor/*" -print0 | xargs -0 -n1 php -l'
