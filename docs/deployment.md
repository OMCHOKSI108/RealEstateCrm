# Deployment & Operations

## Server Requirements

- **PHP:** `^8.2` with extensions: BCMath, Ctype, cURL, DOM, Fileinfo, GD, JSON, Mbstring, OpenSSL, PDO (`pdo_pgsql` or `pdo_mysql`), Tokenizer, XML, Zip, Intl
- **Database:** PostgreSQL 17+ (default in `docker-compose.yml`) or MySQL 8.0+ / MariaDB 10.6+
- **Web Server:** Nginx or Apache with URL rewriting pointed to `public/`
- **Build Tools (source/dev only):** Composer 2.x, Node.js 20+, npm

## Docker Compose Deployment

`docker-compose.yml` provisions `app` (PHP-FPM), `nginx` (port `8080`), `postgres:17-alpine` (host port `5433`), and `redis:alpine` (host port `6380`):

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --class=Database\\Seeders\\BaseSeeder
```

## Web Installer & Manual Setup

- **Web Installer:** Point your web root to `public/`, ensure `storage` and `bootstrap/cache` are writable (`chmod -R 775 storage bootstrap/cache`), and visit `/install` to run the 5-step setup wizard. See [INSTALLATION.md](../INSTALLATION.md) for Apache/Nginx subfolder examples.
- **Manual Setup:** Configure `.env`, run `composer install --no-dev --optimize-autoloader`, `php artisan key:generate`, `php artisan migrate --force`, `php artisan db:seed --class=Database\\Seeders\\BaseSeeder`, and `php artisan storage:link`.

## Scheduled Jobs & Queue Worker

Configure cron to run the Laravel scheduler every minute (required for drip sequences, unclaimed lead assignment, workflow delays, due diligence alerts, AI digests, and backup cleanup):

```cron
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

Run a queue worker (managed via Supervisor in production) for notifications, webhooks, CSV imports, and motivation scoring:

```bash
php artisan queue:work --daemon --tries=3 --timeout=60
```

## Backups & Upgrades

- **Backups:**
  - `php artisan backup:run` — creates a compressed `.sql.gz` backup.
  - `php artisan backup:restore {filename}` — restores from a backup with confirmation.
  - `php artisan backup:clean` — removes old backups (runs daily at 01:00).
- **Upgrades:** Application version is tracked in `VERSION`. Normal upgrades replace code and run migrations without reinstalling; admins can also upload update ZIPs under **Settings > System**. See [UPGRADE.md](../UPGRADE.md).
