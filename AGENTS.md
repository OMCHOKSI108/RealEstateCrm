# InsulaCRM Engineering Instructions

## Architecture

Keep application modules at these locations:

- `client/`: Blade resources, frontend packages and Vite configuration.
- `server/`: Laravel app, bootstrap, config, language packs, plugins, public assets, routes, storage, Artisan and Composer/PHPUnit configuration.
- `infrastructure/`: Compose, dedicated Dockerfiles and container configuration.
- `database/`: migrations, factories and seeders.
- `tests/b_tests/`: backend tests; `tests/f_tests/`: frontend tests.
- `shared-constants/`: authoritative domain JSON and frontend loader.
- `scripts/`: validation, documentation, deployment and hook tooling.
- `docs/`: instructions, reference documents and generated database documentation.

Root application files are limited to README.md, CLAUDE.md, AGENTS.md, .env,
.env.example, .gitignore, .gitattributes, .editorconfig, .dockerignore, LICENSE and VERSION.
Git/CI metadata and environment-owned metadata are excluded from this rule.

## Source and domain rules

- Every tracked PHP, JS, TS, JSX, TSX, Vue and shell source file, and every README.md, must have at most 200 lines.
- Extract focused actions, services, view panels and data modules; preserve scope and execution order.
- Never change assertions, skip tests or hide source files to satisfy a guardrail.
- Store domain statuses, roles, validation rules, query limits and enums in `shared-constants/constants.json`.
- Backend access goes through `App\Support\Constants`; frontend access goes through `shared-constants/index.js`.
- Framework environment names, database identifiers and independent test expectations remain explicit where required by their contracts.
- Feature controllers, services and models inherit the appropriate `server/app/Core/` base.
- Repositories extend BaseRepository and preserve Eloquent tenant scopes.
- Keep authenticated-user contracts and tenant isolation intact.

## Verification order

1. Stop running containers before changing their source/mount layout.
2. Reorganize paths, then run Composer autoload generation, Artisan about and backend tests.
3. Introduce constants and base classes; verify the backend suite.
4. Refactor in batches of 10–15 original files, running backend tests and the line guard after each batch.
5. Regenerate database docs and update instructions/CI.
6. Run all final checks below. Report unavailable tools honestly as blocked.

```bash
composer --working-dir=server dump-autoload
php server/artisan about
(cd server && php artisan test --testsuite=Unit,Feature)
./scripts/check-line-limit.sh
php scripts/validation/root-layout.php
./scripts/sync-db-docs.sh --check
npm ci --prefix client
npm run build --prefix client
npm test --prefix client
(cd infrastructure && docker compose config --quiet && docker compose up -d --build --wait)
./scripts/verify-docker.sh
```

## Database and delivery

- Never edit `docs/database.md` manually. Run `scripts/sync-db-docs.sh` after migration changes.
- The generator uses isolated SQLite and records engine-specific migration source; production PostgreSQL still requires a smoke test.
- Install local pre-push checks with `scripts/setup-hooks.sh`.
- Every Compose service builds from its dedicated `infrastructure/Dockerfile.<service>` with repository-root context.
- Frontend publishes from an unmounted image directory; a shared asset volume is permitted only when stale contents are replaced before readiness.
- Health-gate database/Redis before backend, and backend/frontend before Nginx.
- Root .env is the only environment source. Infrastructure's .env is a symlink for Compose interpolation.
- Preserve uploads, plugin data, environment secrets and database volumes.
- Do not commit, push, publish or delete application data unless the user explicitly requests it.
