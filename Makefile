SHELL := /bin/bash

up:
	docker compose up -d --build
down:
	docker compose down -v
sh:
	docker compose exec app sh
artisan:
	docker compose exec app php artisan $(filter-out $@,$(MAKECMDGOALS))
test:
	docker compose exec app ./vendor/bin/pest --coverage --coverage-html coverage --min=80
stan:
	docker compose exec app ./vendor/bin/phpstan analyse --memory-limit=512M
pint:
	docker compose exec app ./vendor/bin/pint -v
seed:
	docker compose exec app php artisan migrate:fresh --seed
gen-docs:      ## Generar docs Scribe
	docker compose exec app php artisan scribe:generate
clear:     ## Limpiar caches Laravel
	docker compose exec app php artisan optimize:clear