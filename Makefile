.PHONY: build up down restart test shell

build:
	docker compose build

up:
	docker compose up -d

down:
	docker compose down

restart: down up

test:
	docker compose exec php ./vendor/bin/phpunit --testdox

shell:
	docker compose exec php sh
