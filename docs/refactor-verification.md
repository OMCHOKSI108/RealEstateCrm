# Modular refactor verification

Verified locally on 31 December 2026. Changes remain uncommitted and unpushed.

## Implemented

- Client, Laravel, infrastructure, database and test modules use the documented layout.
- Laravel resource/database/environment paths, Composer autoloading, Vite and update packages use the new paths.
- Domain constants use the shared JSON and PHP/JavaScript accessors.
- Common controller, service, repository and model bases are available under `server/app/Core/`.
- Oversized tracked source files were split; the guard also checks untracked source destined for the repository.
- Schema generation, pre-push installer, agent instructions and five CI jobs are configured.
- Seven Compose services have dedicated Dockerfiles, health dependencies and one bridge network.
- Frontend startup replaces stale published bundles from an unmounted image directory.

## Local checks

| Check | Result |
|---|---|
| Composer autoload generation | Pass |
| Composer manifest/lock validation | Pass |
| Laravel Artisan about | Pass; Laravel 12.53.0 |
| Backend PHPUnit | 534 passed; 2,617 assertions |
| Frontend tests | 11 passed; no skips |
| Frontend production build | Pass |
| PHP syntax | 1,661 repository PHP files passed |
| Shell syntax | 13 scripts passed; verifier syntax rechecked after its final update |
| Source/README 200-line guard | Pass; zero violations |
| Root-layout guard | Pass |
| Schema generation and freshness | Pass; 63 tables |
| Hook installer | Pass in a temporary Git repository; preserves a prior hook and is idempotent |
| Compose configuration | Pass |
| Git whitespace validation | Pass |
| Docker image builds | User terminal log confirms all seven service images built; compatibility target not separately verified |
| Live Compose startup and container health | Pass in supplied terminal output: all seven services healthy after probe fix |
| Live HTTP and current CSS bundle | Pass in supplied terminal output: HTTP 302; current manifest CSS bundle served |
| GitHub Actions execution | Not run; no commit or push authorized |

The real repository hook was not installed into its managed Git directory.
Use `./scripts/setup-hooks.sh` from a normal terminal to install it locally.

## Container health regression

The supplied terminal log confirms every dedicated service image built. The backend
then failed its health probe, gating Nginx, worker and scheduler startup as designed.
The shared Laravel log identifies a null client address in Symfony trusted-proxy handling.

`infrastructure/docker/backend/healthcheck.sh` now supplies REMOTE_ADDR and complete
local HTTP metadata. It also rejects explicit non-200 CGI status headers before
checking Laravel's health response. Tests exercise the actual probe with a controlled
FastCGI transport: two checks failed before the patch; all three pass after it.
The complete frontend suite now passes all 11 checks. The subsequent normal-terminal rebuild confirmed PHP-FPM recovery and all seven
services healthy; no health condition was weakened.

## Regression findings

- Calendar date filters excluded date-only records on the final day of a month.
  Inclusive date predicates now preserve those records; month-end tests are fixed to 31 January.
- Demo lead cohorts used overflowing month subtraction on the 31st, producing future ranges.
  No-overflow month arithmetic now keeps creation dates at or before the seeding clock.
- Demo property timestamp redistribution used MySQL-only UPDATE JOIN syntax.
  Correlated query-builder subqueries support PostgreSQL, MySQL and SQLite; tests verify timestamp equality.
- Upload fixtures depended on the host GD extension. A real PNG fixture retains image validation without requiring fixture generation.
- Frontend publisher tests use asynchronous subprocess execution because synchronous spawning is restricted in this session.
  The invalid-source test specifically requires publisher exit code 1, rather than accepting an arbitrary process error.

Backend tests use isolated SQLite databases and temporary storage. Schema docs replay migrations
against isolated SQLite and include engine-specific migration source. The supplied terminal output confirms image construction and PostgreSQL/container readiness.
The backend suite remains SQLite-based; this is not a full PostgreSQL workflow regression run.

## Live verification confirmed

The user ran these commands from the repository root and supplied the successful output:

```bash
cd infrastructure
docker compose up -d --build --wait --wait-timeout 240
docker compose ps
cd ..
./scripts/verify-docker.sh
```

The verifier requires all seven services to be healthy, HTTP 200/302, and the exact
CSS bundle referenced by the backend's current Vite manifest. CI additionally builds
every dedicated Dockerfile plus the compatibility `infrastructure/Dockerfile` target.
The supplied recovery log confirms all seven services healthy, HTTP 302 and the current
CSS bundle. This session itself still cannot access Docker; the compatibility build
target and GitHub CI execution were not separately verified.
