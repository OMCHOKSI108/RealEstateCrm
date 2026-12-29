# InsulaCRM (RRRGroupCRM)

A self-hosted, multi-tenant real estate CRM built on Laravel 12 for wholesaling teams and real estate brokerages.

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## Overview

InsulaCRM ships two business modes in a single codebase: **Wholesaling** (motivated seller leads, ARV/MAO worksheets, Disposition Room, buyer matching) and **Real Estate Agent / Broker** (listings, showings, open houses, commission tracking). Workspaces are isolated per tenant at the query layer, with role-based permissions, automation workflows, and a BYOK AI assistant.

See [docs/architecture.md](docs/architecture.md) for system design, business modes, and plugin hooks.

## Key Features

- **Multi-Tenant & RBAC:** Automatic `tenant_id` query scoping, 7 system roles, custom role builder (33 permissions), 2FA (TOTP), and pluggable SSO.
- **Dual-Mode Pipelines:** Drag-and-drop Lead Kanban and Deal Pipeline with due diligence alerts, checklists, offers, and Disposition Room or Showings/Open Houses.
- **Buyers & List Stacking:** Cash buyer criteria matching, public buyer portal (`/p/{slug}`), CSV list import with normalized address deduplication, and motivation scoring.
- **Automation & AI (BYOK):** Multi-step drip sequences, event-driven workflows, DNC/TCPA enforcement, and 19 AI features (OpenAI, Anthropic, Gemini, Ollama, custom OpenAI-compatible).
- **REST API & Webhooks:** 20+ `/api/v1/` endpoints (`X-API-Key` auth), public lead capture forms (`/forms/{api_key}`), and HMAC-SHA256 outbound webhooks.
- **Localization & Themes:** 38 currencies, 50 countries, 7 language packs (`lang/*.json`), light/dark modes, and whitelabel tenant branding.

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12, Eloquent ORM, Laravel Queues & Scheduler
- **Frontend:** Blade templates, Tabler Admin UI (Bootstrap 5), Vite 7, Tailwind CSS v4, ApexCharts, Leaflet
- **Database & Cache:** PostgreSQL 17 (default in Docker) or MySQL 8.0+ / SQLite (`:memory:` for tests), Redis
- **Tooling:** Composer, PHPUnit 11, Laravel Pint, Node.js 20+, Docker & Docker Compose

## Quick Start

### Prerequisites

- Docker and Docker Compose (or PHP 8.2+, Composer, Node.js 20+, and PostgreSQL/MySQL)

### Run with Docker Compose

1. Clone the repository and create your environment file:

```bash
git clone https://github.com/OMCHOKSI108/InsulaCRM.git
cd InsulaCRM
cp .env.example .env
```

2. Review required keys in [`.env.example`](.env.example): `APP_KEY`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and optional `SUPER_ADMIN_USERNAME` / `SUPER_ADMIN_PASSWORD`.

3. Start the stack, generate an app key, and run migrations:

```bash
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --class=Database\\Seeders\\BaseSeeder
```

4. Verify the app is running:

```bash
curl -I http://localhost:8080/up
```

Open `http://localhost:8080/login` (or `/install` for the web installer). See [docs/configuration.md](docs/configuration.md) for optional demo seeders.

## Project Layout

```text
.
├── app/                # Controllers (Web & Api/), Models, Services, Jobs, Middleware, Policies
├── bootstrap/          # App bootstrap, middleware aliases, exception logging, scheduler
├── config/             # Laravel and application configuration files
├── database/           # Migrations, model factories, and Base/Demo seeders
├── docs/               # Architecture, configuration, API, deployment, and plugin guides
├── lang/               # JSON translation files (en, nl, de, fr, es, pt, it)
├── plugins/            # Drop-in plugin directory (includes hello-world sample)
├── public/             # Entrypoint, static CSS/JS themes, built Vite assets
├── resources/          # Blade views, CSS/JS sources
├── routes/             # web.php (UI/auth) and api.php (/api/v1/*)
├── scripts/            # Release, deploy, and install helper scripts
└── tests/              # PHPUnit Feature/Unit suites and Node frontend asset tests
```

## Documentation

| Guide | Description |
|---|---|
| [docs/architecture.md](docs/architecture.md) | Business modes, multi-tenancy, roles, core modules, and plugin hooks |
| [docs/configuration.md](docs/configuration.md) | `.env` reference, in-app Settings tabs, and demo data seeders |
| [docs/api.md](docs/api.md) | `/api/v1/` endpoints, auth, rate limits, public forms, and webhooks |
| [docs/deployment.md](docs/deployment.md) | Server requirements, Docker, web installer, cron, queues, and backups |
| [docs/troubleshooting.md](docs/troubleshooting.md) | Common install, onboarding, CSS, and test setup issues |
| [docs/plugin-development.md](docs/plugin-development.md) | Plugin manifest, `BasePlugin`, hooks, and extension points |
| [INSTALLATION.md](INSTALLATION.md) | Detailed Apache, Nginx, and subfolder deployment guide |
| [UPGRADE.md](UPGRADE.md) | Version upgrade procedure (`VERSION` file and migrations) |
| [ROADMAP.md](ROADMAP.md) | Current release state, deferred items, and known gaps |

## Common Commands

```bash
php artisan test --testsuite=Unit,Feature   # Run backend & Blade view tests
npm run build && npm test                   # Build Vite assets and run frontend tests
./vendor/bin/pint                           # Format PHP code (Laravel Pint)
php artisan migrate --force                 # Run database migrations
php artisan backup:run                      # Create compressed database backup
```

## Contributing & License

- Contributions: see [CONTRIBUTING.md](CONTRIBUTING.md)
- Release history: see [CHANGELOG.md](CHANGELOG.md)
- License: [MIT License](LICENSE)
