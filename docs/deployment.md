# Deployment & Operations

## Server Requirements

- **PHP:** `^8.2` with extensions: BCMath, Ctype, cURL, DOM, Fileinfo, GD, JSON, Mbstring, OpenSSL, PDO (`pdo_pgsql` or `pdo_mysql`), Tokenizer, XML, Zip, Intl
- **Database:** PostgreSQL 17+ (default in `infrastructure/docker-compose.yml`) or MySQL 8.0+ / MariaDB 10.6+
- **Web Server:** Nginx or Apache with URL rewriting pointed to `server/public/`
- **Build Tools (source/dev only):** Composer 2.x, Node.js 22+, npm

## Docker Compose Deployment

`infrastructure/docker-compose.yml` builds backend, frontend, PostgreSQL, Redis, Nginx, worker and scheduler services. See [container architecture](containers.md) for readiness, persistence and fresh-asset publication.

```bash
[ -f .env ] || cp .env.example .env
docker compose -f infrastructure/docker-compose.yml up -d --build
docker compose -f infrastructure/docker-compose.yml exec backend php artisan key:generate
docker compose -f infrastructure/docker-compose.yml exec backend php artisan migrate --force
docker compose -f infrastructure/docker-compose.yml exec backend php artisan db:seed --class=Database\\Seeders\\BaseSeeder
```

## Web Installer & Manual Setup

- **Web Installer:** Point your web root to `server/public/`, ensure `storage` and `server/bootstrap/cache` are writable (`chmod -R 775 server/storage server/bootstrap/cache`), and visit `/install` to run the 5-step setup wizard. See [installation.md](installation.md) for Apache/Nginx subfolder examples.
- **Manual Setup:** Configure `.env`, run `composer install --working-dir=server --no-dev --optimize-autoloader`, `php server/artisan key:generate`, `php server/artisan migrate --force`, `php server/artisan db:seed --class=Database\\Seeders\\BaseSeeder`, and `php server/artisan storage:link`.

## Scheduled Jobs & Queue Worker

Configure cron to run the Laravel scheduler every minute (required for drip sequences, unclaimed lead assignment, workflow delays, due diligence alerts, AI digests, and backup cleanup):

```cron
* * * * * cd /path-to-project && php server/artisan schedule:run >> /dev/null 2>&1
```

Run a queue worker (managed via Supervisor in production) for notifications, webhooks, CSV imports, and motivation scoring:

```bash
php server/artisan queue:work --daemon --tries=3 --timeout=60
```

## Backups & Upgrades

- **Backups:**
  - `php server/artisan backup:run` — creates a compressed `.sql.gz` backup.
  - `php server/artisan backup:restore {filename}` — restores from a backup with confirmation.
  - `php server/artisan backup:clean` — removes old backups (runs daily at 01:00).
- **Upgrades:** Application version is tracked in `VERSION`. Normal upgrades replace code and run migrations without reinstalling; admins can also upload update ZIPs under **Settings > System**. See [upgrade.md](upgrade.md).
