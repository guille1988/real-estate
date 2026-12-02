# Real Estate Template

A Laravel template for building real estate websites: a public-facing site with property search, contact/inquiry/newsletter forms, and a **custom-built admin panel** to manage all the content and leads generated. Designed to be reused as a base across different real estate/brokerage projects, adapting branding, domain, and institutional content as needed.

> This is not a single client project — it's the base other real estate sites of this kind are built on.

## Table of contents

- [Overview](#overview)
- [Tech stack](#tech-stack)
- [Architecture](#architecture)
- [Domain model](#domain-model)
- [Admin panel](#admin-panel)
- [Infrastructure and Docker](#infrastructure-and-docker)
- [Getting started](#getting-started)
- [Useful commands](#useful-commands)
- [Testing and code quality](#testing-and-code-quality)
- [Environment variables](#environment-variables)
- [Roadmap / known limitations](#roadmap--known-limitations)
- [License](#license)

## Overview

The template covers both halves of a real estate site:

- **Public site**: home, services, about, contact, and a property search with filters (location, type, price, area, rooms) plus a detail page per property.
- **Backoffice**: a purpose-built admin panel (no third-party package like Filament/Nova) to manage properties with their images, amenities, and pricing, and to handle leads coming in through the site's various forms.

It's single-tenant/single-brand (not multi-tenant) and has no visitor accounts: the only authenticated users are the staff operating the admin panel.

## Tech stack

### Backend

| Component             | Detail                                                                                                                      |
| --------------------- | --------------------------------------------------------------------------------------------------------------------------- |
| Language / Framework  | PHP ^8.5, Laravel ^13.0                                                                                                     |
| Frontend bridge       | Inertia.js v3 (`inertiajs/inertia-laravel`)                                                                                 |
| Queues / monitoring   | Laravel Horizon (Redis)                                                                                                     |
| Auth                  | Custom session auth for the admin panel, optional two-factor authentication through Laravel Fortify                         |
| Validation / DTOs     | One FormRequest per endpoint; pure `final readonly` Data objects (`app/Data`) only where the input travels to another class |
| Authorization         | Policies (`app/Policies`) applied with `#[Authorize]` on each controller method                                             |
| Images                | `intervention/image` (configurable Imagick/GD driver)                                                                       |
| Typed frontend routes | `laravel/wayfinder`                                                                                                         |

### Frontend

| Component                | Detail                                                                                                                                                                                                                                                 |
| ------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Framework                | Vue 3 (Composition API) + TypeScript                                                                                                                                                                                                                   |
| SPA bridge               | Inertia.js v3. The SSR bundle is built by `npm run build`; its server is not part of the development services: `npm run dev` renders on the server by itself, `make init-ssr` starts it on demand and `make test-browser` starts it for the smoke test |
| Build                    | Vite+ 1.5, on Vite 8 (`laravel-vite-plugin`, `@laravel/vite-plugin-wayfinder`)                                                                                                                                                                         |
| Styling                  | Tailwind CSS + `@tailwindcss/forms`                                                                                                                                                                                                                    |
| UI                       | Headless UI, Heroicons                                                                                                                                                                                                                                 |
| Charts (admin dashboard) | Chart.js + vue-chartjs                                                                                                                                                                                                                                 |
| Notifications            | vue3-toastify                                                                                                                                                                                                                                          |

### Infrastructure

| Component                | Detail                                                        |
| ------------------------ | ------------------------------------------------------------- |
| Local environment        | Laravel Sail (Docker Compose)                                 |
| Database                 | MySQL 8.4                                                     |
| Cache / session / queues | Redis (alpine)                                                |
| Workers                  | Dedicated container running Horizon (`horizon:listen --poll`) |
| Scheduler                | Dedicated container running `schedule:work`                   |

## Architecture

The backend does **not** use the repository pattern or a third-party admin package. It follows its own layered architecture, designed to keep controllers thin and the domain testable:

```
Request → FormRequest (validation) → Controller → Data → Builder (query) → Action (side effects) → Resource (output) → inertia()->render
```

- **`app/Http/Controllers`** — thin controllers with no business logic. Simple pages use single-action, invokable (`__invoke`) controllers (e.g. `HomeController`, `AboutController`, `Admin/DashboardController`); resources with multiple operations use regular resourceful controllers (e.g. `PropertyController`, `ContactController`, and most of `Admin/*`).
- **`app/Http/Requests`** — one FormRequest per endpoint: rules, messages and, when the input travels to another class, `toData()`.
- **`app/Data`** — pure `final readonly` objects that carry validated input to builders and actions. They do not validate. Split between the public site (`PropertyData`, `ContactMessageData`, ...) and the admin panel (`app/Data/Admin/*`).
- **`app/Policies`** — who may do what; controllers apply them with `#[Authorize]`.
- **`app/Builders`** — custom query builders per model (attached via `#[UseEloquentBuilder]`), holding search/filter scopes (e.g. `PropertyBuilder::search()`, `::featured()`).
- **`app/Actions`** — one `final readonly` class with a single `execute()` per operation (bulk delete, dashboard stats calculation, image/profile storage). They know nothing about HTTP: no cache and no pagination.
- **`app/Http/Resources`** — shape the data sent to the frontend, split into public resources and `Resources/Admin/*`.
- **`app/Enums`** — the entire domain vocabulary lives in typed enums (`PropertyTypeEnum`, `PropertyLocationEnum`, `PricingDetailCategoryEnum`, etc.), including the Inertia page mapping (`PageEnum`).

Cross-cutting conventions:

- Every model uses `HasUuids` as its route key — no auto-incrementing IDs are ever exposed in URLs.
- `declare(strict_types=1)` and `final` classes throughout the domain code.
- Architectural conventions are enforced by their own test suite (`tests/Architecture`), not just by documentation.
- There's no `routes/api.php`: all data exchange with the frontend goes through Inertia over `routes/web.php`.

## Domain model

**Core — properties:**

- `Property` — the central entity (title, description, address, type, location, rooms, area, price, featured flag).
- `Image` — photos belonging to a property, with one flagged as default. Each photo is kept in two versions, a light low quality one for listings and thumbnails and a high quality one for the gallery and social previews, under `images/{property uuid}/{photo uuid}/`.
- `Amenity` — features/amenities attached to a property.
- `PricingDetail` — pricing line items attached to a property, grouped by category.

**Leads (three distinct sources, all with `read_at` to track whether they've been read):**

- `Inquiry` — an inquiry made from a specific property's detail page.
- `PropertyMessage` — a lead from the general "find me a property" form (not tied to a specific property).
- `ContactMessage` — messages from the general contact form.
- `Subscriber` — newsletter subscription (email only).

**Institutional content (no model and no table):**

The team, the clients, the testimonials, the frequently asked questions and the offices are fixed text of the site, so they live with the rest of its texts, translated, in `lang/<language>/team.php`, `clients.php`, `testimonials.php`, `faq.php` and `offices.php`. The frontend reads each one whole, and the photos of the team and the testimonials are fixed images of the `assets` disk named after the key of each person.

**Users:**

- `User` — staff/admin only (`is_admin`). There are no visitor accounts and no per-property `Agent` model: the site represents a single company/brokerage, not multiple agents.

## Admin panel

A purpose-built panel using Inertia + Vue under `/admin`, with session-based authentication (`web` guard). It's application code, not an installed package.

Manageable from the admin panel (CRUD + bulk delete where applicable):

- **Properties** — create/edit/delete properties.
- **Images** — upload and pick the default image per property.
- **Pricing Details** — pricing line items per property.
- **Amenities** — amenities per property.
- **Property Messages / Inquiries / Contact Messages** — lead inboxes, with a detail view, read tracking, and deletion (single and bulk).
- **Subscribers** — list and delete newsletter subscribers.
- **Dashboard** — stats (last 7 days and 12 months of messages, the last 30 days against the 30 before, unread counts) rendered with Chart.js.
- **Profile** — the logged-in admin's own data and avatar, and the optional two-factor authentication: an authenticator app code after the password, with recovery codes.

Team, Clients, Testimonials, FAQ, and Office Locations have **no screen in the admin panel**: they're "brand"/institutional content, edited in `lang/` when adapting the template to a new project.

## Languages

The site and the panel are translated into English, Spanish, French and Italian, like seller-forge:

- Every text lives in `lang/<language>/<group>.php`. `php artisan lang:export` copies them to `resources/js/lang/<language>.json` (out of git), and Vite runs it on every build and whenever a file of `lang/` changes; `make al` runs it too.
- The frontend writes a text with `t('group.key')` (`resources/js/lib/translations.ts`), typed by `TranslationKeyType`, and reads a whole group of content with `content('offices')`.
- The public site and the panel keep a language each, picked from a dropdown with flags: the site in a cookie, the panel in the administrator's account (`users.locale`). Until one is picked, the browser's language is used, and English when the browser asks for none of the four.

## Appearance

The site and the panel can be seen light, dark or following the system, picked from a menu beside the language one. Like the language, the site keeps the choice in a cookie and the panel in the administrator's account (`users.appearance`); a new visitor sees the appearance of their system. The components paint with the theme colors of `resources/css/app.css` (`canvas`, `ink`, `shade-*`), which are the original grays in the dark appearance and turn around in the light one.

## Infrastructure and Docker

The development environment runs entirely on **Laravel Sail** (`compose.yaml`), with 6 services:

| Service     | Image / build                              | Role                                                       |
| ----------- | ------------------------------------------ | ---------------------------------------------------------- |
| `app`       | Sail PHP 8.5 runtime                       | Application (HTTP + Vite dev server)                       |
| `mysql`     | `mysql:8.4`                                | Database                                                   |
| `redis`     | `redis:alpine`                             | Cache, session, and queues                                 |
| `horizon`   | Sail PHP 8.5 runtime (same image as `app`) | Runs Laravel Horizon (`php artisan horizon:listen --poll`) |
| `scheduler` | Sail PHP 8.5 runtime (same image as `app`) | Runs the scheduler (`php artisan schedule:work`)           |
| `mailpit`   | `axllent/mailpit:latest`                   | Catches the mail the app sends, at http://localhost:8025   |

This setup is intended for **local development**. Continuous integration runs on GitHub Actions (`.github/workflows/ci.yml`): on every push to `main` and every pull request, four jobs run in parallel — PHP code style, refactoring rules and static analysis; frontend format, lint, types and build; the whole test suite with 100% coverage against MySQL 8.4; and the browser tests in Chromium, where the smoke test opens every page rendered by the SSR server. Today the repo does not include:

- A Dockerfile or build configuration for production.
- Deployment configuration (no Forge, Vapor, Envoyer, or Deployer).

When adopting the template for a real project, these two things are the first to define, depending on where it will be hosted.

## Getting started

Requirements: Docker and Docker Compose.

```bash
# 1. Clone the repo and copy the environment file
cp .env.example .env

# 2. Adjust .env: APP_NAME, DB/Redis credentials if needed,
#    and especially ADMIN_EMAIL and ADMIN_PASSWORD (see the environment variables section)

# 3. Bring up the containers, install dependencies, migrate, and build
make init
```

`make init` brings up the containers (`sail up -d`), runs `make whole` (dependency update + full setup + tests), and finally starts `sail npm run dev`.

If you'd rather do it manually:

```bash
sail up -d
sail composer install
sail artisan migrate:fresh --seed
sail npm install
sail npm run dev
```

The site will be available at `http://localhost` (or whatever port `APP_PORT` is set to), and Horizon at `/horizon`.

## Useful commands

Shortcuts defined in the `Makefile` (all run inside the Sail containers):

| Command              | What it does                                                                                                                                           |
| -------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `make init`          | Brings up containers + full setup + `npm run dev`                                                                                                      |
| `make init-ssr`      | Same as `make init`, but instead of `npm run dev` it builds the frontend and starts the SSR server in the foreground (stop it with Ctrl+C)             |
| `make al`            | Formats seeder images, migrates and seeds from scratch, regenerates Wayfinder routes, clears caches                                                    |
| `make all`           | `al` + the full test suite and the browser tests                                                                                                       |
| `make whole`         | `composer update` + `all`                                                                                                                              |
| `make migrate-seed`  | `artisan migrate:fresh --seed`                                                                                                                         |
| `make wayfinder`     | Regenerates the typed route helpers in `resources/js/{actions,routes,wayfinder}`                                                                       |
| `make clear`         | `artisan clear:all`                                                                                                                                    |
| `make test`          | Builds the frontend and runs `composer test` (see details below)                                                                                       |
| `make test-browser`  | Builds the frontend, starts the SSR server for the smoke test and runs the browser tests (`composer test:browser`, a real Chromium through Playwright) |
| `make logs`          | Tails the application logs in the terminal (`artisan pail`)                                                                                            |
| `make test-baseline` | Records from scratch the state TIA uses to run only the tests a change affects (`pest --tia --fresh`)                                                  |
| `make build`         | `sail build --no-cache`                                                                                                                                |
| `make down`          | `sail down`                                                                                                                                            |

The most relevant `composer.json` / `package.json` scripts:

| Script                        | What it runs                                                                       |
| ----------------------------- | ---------------------------------------------------------------------------------- |
| `composer lint`               | Rector + Pint (also over the Blade views) + `npm run check:fix`: fixes what it can |
| `composer test:audit`         | `composer audit` + `npm audit` (high severity)                                     |
| `composer test:lint`          | Pint (`--test`, also over the Blade views) + `npm run check`                       |
| `composer test:types`         | Larastan/PHPStan + `npm run types:check`                                           |
| `composer test:quality`       | Rector in `--dry-run` mode                                                         |
| `composer test:type-coverage` | Pest, requires 100% type coverage                                                  |
| `composer test:feature-unit`  | Pest, requires 100% feature/unit coverage                                          |
| `composer test`               | Runs all of the above in sequence, except `lint`                                   |
| `npm run build`               | Vite+ build (client and SSR)                                                       |
| `npm run check`               | Vite+ `vp check`: Oxlint (type-aware) and Oxfmt over the project                   |
| `npm run check:fix`           | The same, fixing what it can                                                       |
| `npm run types:check`         | `vue-tsc` over `resources/js`                                                      |

## Testing and code quality

- **Pest 5** as the test runner (on top of PHPUnit), with the `Unit`, `Feature` and `Architecture` suites (the last one enforces the conventions described above) and browser tests in `tests/Browser`.
- **100% coverage is required**, both type coverage (`test:type-coverage`) and feature/unit coverage (`test:feature-unit`) — `composer test` fails if it drops below that threshold.
- **Larastan/PHPStan** for static analysis, **Rector** for refactor/upgrade rule checks, **Pint** for PHP code style.
- **Vite+** (`vp check`) for the frontend: Oxlint with type-aware TypeScript rules, and Oxfmt, which also sorts the imports and the Tailwind classes. `vue-tsc` checks the types at the strictest settings of `tsconfig.json`.

## Environment variables

Summary of what's relevant in `.env.example` (see the full file for the rest):

| Variable                                              | Default   | Note                                                                                                                                                                                                                                                                                            |
| ----------------------------------------------------- | --------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `DB_CONNECTION` / `DB_HOST`                           | `mysql`   | Points at Sail's `mysql` service                                                                                                                                                                                                                                                                |
| `CACHE_STORE` / `SESSION_DRIVER` / `QUEUE_CONNECTION` | `redis`   | Everything runs on the `redis` service                                                                                                                                                                                                                                                          |
| `FILESYSTEM_DISK`                                     | `local`   | `AWS_*` variables are ready to enable S3, but empty by default                                                                                                                                                                                                                                  |
| `MAIL_MAILER`                                         | `smtp`    | Sends to Mailpit (`MAIL_HOST=mailpit`), seen at http://localhost:8025. Supports Postmark/SES/Resend via `config/services.php`                                                                                                                                                                   |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD`                      | —         | Credentials of the administrator the seeder creates. Both are required and have no default: seeding fails while either is missing. Never commit real values.                                                                                                                                    |
| `TURNSTILE_SITE_KEY` / `TURNSTILE_SECRET_KEY`         | test keys | Keys of the Cloudflare Turnstile captcha of the public forms. `.env.example` carries Cloudflare's test keys, which always pass on any domain, `localhost` included. For production, create a free Cloudflare account, add a widget under **Turnstile** with your domain, and put its keys here. |

## Roadmap / known limitations

Things the template doesn't yet solve — worth keeping in mind before taking it to production or assuming they're already covered:

- **No continuous deployment**: CI checks every push and pull request, but nothing deploys the application.
- **No deployment configuration**: no Forge, Vapor, Envoyer, Deployer, or production Dockerfile.
- **No sitemap**: every page has its title, description and social preview (`laravel/head`, `app/Extensions/Head`), but there is no `sitemap.xml` for search engines.
- **No public API**: there's no `routes/api.php`; all data traffic goes through Inertia. If a future project needs to expose data to an external client (mobile app, integration), it has to be built from scratch (`php artisan install:api` installs Sanctum and `routes/api.php` as a base).

## License

MIT, as declared in `composer.json`.
