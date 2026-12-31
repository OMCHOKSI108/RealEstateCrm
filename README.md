# InsulaCRM

A self-hosted, multi-tenant real estate CRM built on Laravel 12, with wholesaling
and brokerage modes, lead/client management, property listings, transactions,
showings, tasks, automation, reporting and configurable AI integrations.

## Project layout

| Directory | Responsibility |
|---|---|
| `client/` | Blade resources, frontend dependencies and Vite |
| `server/` | Laravel application and runtime storage |
| `infrastructure/` | Dedicated Dockerfiles, Compose and container configuration |
| `database/` | Migrations, factories and seeders |
| `tests/b_tests/` | PHPUnit backend tests |
| `tests/f_tests/` | Node frontend tests |
| `shared-constants/` | Domain JSON plus PHP/JavaScript accessors |
| `scripts/` | Guardrails, documentation, hooks and deployment tooling |
| `docs/` | Project documentation and generated database reference |

## Docker startup

Create a root environment file once, without overwriting existing credentials:

```bash
[ -f .env ] || cp .env.example .env
cd infrastructure
docker compose up -d --build
```

Open **http://localhost:8080**. A new database uses the web installer at `/install`.
Compose starts database, Redis, backend, frontend, worker, scheduler and Nginx.
Infrastructure's `.env` symlink supplies root values without duplicating secrets.
Each image has a dedicated Dockerfile. Frontend assets are baked into the frontend
image, republished before readiness and proxied by Nginx; rebuilding removes stale bundles.

```bash
# Run these from infrastructure/:
docker compose ps
docker compose logs --tail=100 backend nginx frontend
docker compose exec backend php artisan migrate --force
docker compose down
```

Database volumes and host `server/storage/` persist across ordinary shutdowns.
Do not use `down -v` unless you intend to delete database/cache volumes.
See [installation](docs/installation.md) and [container architecture](docs/containers.md).

## Local development

Requires PHP 8.2+, Composer, Node 22+, and a configured PostgreSQL/MySQL database.

```bash
composer install --working-dir=server
php server/artisan key:generate
php server/artisan migrate
npm ci --prefix client
npm run build --prefix client
php server/artisan serve
```

For frontend development, run `npm run dev --prefix client` in another terminal.
The root `.env` remains shared; Laravel's application root is `server/`.

## Verification

```bash
./scripts/check-line-limit.sh
php scripts/validation/root-layout.php
./scripts/sync-db-docs.sh --check
(cd server && php artisan test --testsuite=Unit,Feature)
npm run build --prefix client
npm test --prefix client
./scripts/verify-docker.sh
```

Regenerate schema documentation with `./scripts/sync-db-docs.sh`.
Install the local pre-push hook with `./scripts/setup-hooks.sh`.
Every tracked source file and README.md has a 200-line limit; see [AGENTS.md](AGENTS.md).

## Documentation

- [Architecture](docs/architecture.md) and [database schema](docs/database.md)
- [Configuration](docs/configuration.md) and [API](docs/api.md)
- [Deployment](docs/deployment.md) and [upgrades](docs/upgrade.md)
- [Troubleshooting](docs/troubleshooting.md) and [Indian demo data](docs/indian-demo-data.md)
- [Frontend design](docs/frontend-design.md) and [plugins](docs/plugin-development.md)
- [Roadmap](docs/roadmap.md), [changelog](docs/changelog.md) and [credits](docs/credits.md)
- [Contributing](.github/CONTRIBUTING.md)

MIT licensed; retain the notices in [LICENSE](LICENSE).
