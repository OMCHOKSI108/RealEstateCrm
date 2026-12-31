# InsulaCRM Agent Instructions

Follow `AGENTS.md`; it is the authoritative engineering and verification guide.

## Required structure

- Frontend: `client/`.
- Laravel: `server/`.
- Container setup: `infrastructure/`.
- Migrations, factories and seeders: `database/`.
- Backend tests: `tests/b_tests/`; frontend tests: `tests/f_tests/`.
- Shared domain data: `shared-constants/constants.json`.
- Tooling: `scripts/`; documentation: `docs/`.
- Keep only the root files listed in AGENTS.md; do not reintroduce root package manifests or generated caches.

## Required implementation rules

- Maximum 200 lines per tracked PHP/JS/TS/JSX/TSX/Vue/shell source and README.md.
- Split by responsibility while preserving execution order, public APIs and tenant isolation.
- Consume domain data through `App\Support\Constants` or `shared-constants/index.js`.
- Use BaseController, BaseService, BaseRepository and BaseModel from `server/app/Core/`.
- Keep database docs generated from migrations, never handwritten.
- Each Docker service requires its own Dockerfile and repository-root build context.
- Asset volumes must be refreshed from image contents before readiness; never let stale contents hide a rebuilt frontend.

## Required gates

Verify autoload/startup/backend tests after layout changes.
Run PHPUnit and the line guard after each refactoring batch.
Before completion, run line/layout guards, database-doc sync, backend/frontend tests,
frontend build, all Docker image builds, healthy Compose startup and HTTP verification.
Use `scripts/setup-hooks.sh` to install pre-push documentation and line checks.
Report blocked verification precisely; do not weaken a check or mark it passed without execution.

Do not commit or push unless explicitly requested. Preserve real data and credentials.
