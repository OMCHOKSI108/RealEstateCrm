# Container architecture

Run Compose from `infrastructure/`; it reads the root `.env` through a symlink.
The symlink contains only `../.env`, not credentials. All build contexts are the
repository root. Never commit the actual root environment file.

| Service | Dockerfile | Role |
|---|---|---|
| frontend | Dockerfile.frontend | Builds client/shared constants and serves immutable Vite bundles internally |
| backend | Dockerfile.backend | Builds PHP-FPM, Laravel, dependencies, views and matching Vite manifest |
| database | Dockerfile.database | PostgreSQL 17, root database settings and readiness probe |
| nginx | Dockerfile.nginx | Port 8080; PHP to backend, `/build/` to frontend, public/static/uploads |
| redis | Dockerfile.redis | Redis 7 with persistence and optional password |
| worker | Dockerfile.worker | Same PHP build layers; queue processing |
| scheduler | Dockerfile.scheduler | Same PHP build layers; Laravel scheduler |

`infrastructure/Dockerfile` is the compatibility backend build target required by
repository guardrails. It matches Dockerfile.backend.

## Readiness and fresh UI

Database/Redis health checks gate backend startup. Backend's FastCGI `/up` check
boots Laravel; frontend exposes `/healthz`. Nginx waits for both. Worker and
scheduler start after backend is healthy.

Vite compilation happens during image builds. Both backend and frontend use the
same deterministic client/shared-constants inputs, so the backend manifest points
to the frontend's current bundle names. `/build/` is a preferred proxy location,
not a local static-file fallback. The publisher deletes stale published contents and copies the current image bundles before readiness. Its source remains outside the mount, so a volume cannot hide newly built UI.

Rebuild after source changes:

```bash
cd infrastructure
docker compose up -d --build --wait
cd ..
./scripts/verify-docker.sh
```

The verification script requests the live app, then fetches the exact CSS bundle
named by the backend manifest. This catches stale/missing frontend deployments.

## Persistence and environment

The fixed Compose project name `insulacrm` retains the previous PostgreSQL/Redis
volume names. Host `server/storage/`, `server/plugins/` and the root `.env` are
shared with the appropriate PHP services; Nginx gets storage read-only.
PHP services share the source checkout, preserving the existing editing, plugin and in-app updater workflow. Nginx reads public assets from that checkout. Vite assets are published from the frontend image into the shared published build directory. Fresh checkouts bootstrap Composer dependencies from the backend image; existing developer dependencies are retained. Run Composer install after changing the host lockfile.

Set APP_PORT, DB_EXTERNAL_PORT and REDIS_EXTERNAL_PORT in the root environment to
change published ports. Defaults are 8080, 5433 and 6380. Database/cache host ports
bind only to loopback. Keep SESSION_SECURE_COOKIE=false for local plain HTTP;
use true with HTTPS in production. Use strong database/cache credentials for a
production installation.

APP_KEY is read from the root file rather than pinned in FPM's environment.
The entrypoint generates a key only when the root key assignment is absent/empty.
It never regenerates an existing key. PHP workers use UID/GID 1000 for local
filesystem compatibility; adapt that mapping for hosts using another UID.

## CI and limitations

CI validates Compose, builds all eight Dockerfile targets, starts the stack with
health checks, and tests the app/current frontend asset. Local verification needs
an accessible Docker daemon and network access for missing image/npm dependencies.
Do not report a live stack as healthy when daemon access is unavailable.

After an in-app ZIP update, rebuild the Compose stack so its image baseline also includes the new source. The source deployment and recovery workflow remains available; queue workers are restarted after patching.
