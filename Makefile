.PHONY: format-seeder-images migrate-seed wayfinder clear lint test update al all whole init init-ssr build down

format-seeder-images:
	@echo Formatting seeder images...
	@./vendor/bin/sail artisan format:seeder-images

migrate-seed:
	@echo Running migration and seeders...
	@./vendor/bin/sail artisan migrate:fresh --seed

wayfinder:
	@echo Generating wayfinder routes and actions...
	@./vendor/bin/sail artisan wayfinder:generate --path=resources/js/Routes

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

update:
	@echo Running composer update...
	@./vendor/bin/sail composer update

al: format-seeder-images migrate-seed wayfinder clear

all: al test

whole: update all

init:
	@echo Initiating...
	@./vendor/bin/sail up -d
	make whole
	@./vendor/bin/sail npm run dev

init-ssr:
	@echo Initiating with server-side rendering...
	@./vendor/bin/sail up -d
	make whole
	@./vendor/bin/sail npm run build
	@./vendor/bin/sail artisan inertia:start-ssr

build:
	@echo Building...
	@./vendor/bin/sail build --no-cache

down:
	@echo Shutting down...
	@./vendor/bin/sail down