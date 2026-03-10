build:
	docker compose build

up:
	docker compose up app

down:
	docker compose down

shell:
	docker compose run --rm app sh

install:
	docker compose run --rm app composer install

key:
	docker compose run --rm app php artisan key:generate --show
