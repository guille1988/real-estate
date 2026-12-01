.PHONY: up install dev format-seeder-images migrate-seed wayfinder clear lint test test-browser test-stress test-baseline update al all whole init init-ssr build down

# Sail is installed by Composer, so on a fresh clone the first install runs in a throwaway Composer container; it only copies what composer.lock pins, and the scripts run later inside Sail.
vendor:
	@echo Installing Composer dependencies without Sail...
	@docker run --rm -u "$$(id -u):$$(id -g)" -v "$$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install --ignore-platform-reqs --no-scripts

.env:
	@echo Creating .env from .env.example...
	@cp .env.example .env

up:
	@echo Starting containers...
	@./vendor/bin/sail up -d

install:
	@echo Installing dependencies...
	@./vendor/bin/sail composer install
	@./vendor/bin/sail npm install
	@./vendor/bin/sail npx playwright install chromium
	@grep -q '^APP_KEY=base64:' .env || ./vendor/bin/sail artisan key:generate

dev:
	@echo Starting Vite...
	@./vendor/bin/sail npm run dev

format-seeder-images:
	@echo Formatting seeder images...
	@./vendor/bin/sail artisan format:seeder-images

migrate-seed:
	@echo Running migration and seeders...
	@./vendor/bin/sail artisan migrate:fresh --seed

wayfinder:
	@echo Generating wayfinder routes and actions...
	@./vendor/bin/sail artisan wayfinder:generate --with-form
	@./vendor/bin/sail artisan lang:export

clear:
	@echo Clearing all types of cache...
	@./vendor/bin/sail artisan clear:all

lint:
	@echo Fixing code style...
	@./vendor/bin/sail composer lint
	@./vendor/bin/sail bin pint --blade resources/views

test:
	@echo Running tests...
	@./vendor/bin/sail composer test

test-browser:
	@echo Running browser tests...
	@./vendor/bin/sail npm run build
	@./vendor/bin/sail composer test:browser

test-stress:
	@echo Running stress tests...
	@./vendor/bin/sail composer test:stress

test-baseline:
	@echo Recording the test cache baseline...
	@./vendor/bin/sail bin pest --tia --fresh

update:
	@echo Running composer update...
	@./vendor/bin/sail composer update

al: format-seeder-images migrate-seed wayfinder clear

all: al test test-browser test-stress

whole: update all

init: vendor .env up install whole dev

init-ssr: vendor .env up install whole
	@echo Initiating with server-side rendering...
	@./vendor/bin/sail npm run build
	@./vendor/bin/sail artisan inertia:start-ssr

build:
	@echo Building...
	@./vendor/bin/sail build --no-cache

down:
	@echo Shutting down...
	@./vendor/bin/sail down