.PHONY: up install dev logs format-seeder-images migrate-seed wayfinder clear lint assets test test-browser test-baseline update al all whole init init-ssr build down

# Sail is installed by Composer, so on a fresh clone the first install runs in a throwaway Composer container; it only copies what composer.lock pins, and the scripts run later inside Sail.
# Laravel publishes that container only up to PHP 8.4, older than the runtime of Sail, which --ignore-platform-reqs allows.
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

logs:
	@echo Tailing the application logs...
	@./vendor/bin/sail artisan pail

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

# The tests render the pages with the build, so a fresh clone builds the frontend before testing; make runs it once per command.
assets:
	@echo Building the frontend...
	@./vendor/bin/sail npm run build

test: assets
	@echo Running tests...
	@./vendor/bin/sail composer test

# The server of SSR keeps the bundle it started with, so it starts again from the one just built.
test-browser: assets
	@echo Starting the server of SSR...
	@./vendor/bin/sail artisan inertia:stop-ssr > /dev/null 2>&1 || true
	@./vendor/bin/sail exec -d -u sail app php artisan inertia:start-ssr
	@until ./vendor/bin/sail artisan inertia:check-ssr > /dev/null 2>&1; do sleep 1; done
	@echo Running browser tests...
	@./vendor/bin/sail composer test:browser

test-baseline:
	@echo Recording the test cache baseline...
	@./vendor/bin/sail bin pest --tia --fresh

update:
	@echo Running composer and npm update...
	@./vendor/bin/sail composer update
	@./vendor/bin/sail npm update
	@./vendor/bin/sail npx playwright install chromium

al: format-seeder-images migrate-seed wayfinder clear

all: al test test-browser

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