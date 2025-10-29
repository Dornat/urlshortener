# Set the docker compose command here.
# Change to 'docker-compose' if you prefer the legacy CLI, or set via environment: make DC=docker-compose install
DC ?= docker compose

.PHONY: up down install restart logs ps exec

up:
	@$(DC) up -d

down:
	@$(DC) down

install: up
	$(DC) exec app composer install --no-interaction --prefer-dist --optimize-autoloader
	$(DC) exec app php artisan migrate
	chmod 777 -R storage
	chmod 777 -R database

restart:
	@$(DC) restart

logs:
	@$(DC) logs -f

ps:
	@$(DC) ps --format table"{{.Name}}\t{{.Ports}}\t{{.Service}}\t{{.Status}}"

exec:
	@$(DC) exec app sh
