# Architecture & Feature Reference

InsulaCRM (RRRGroupCRM) is a self-hosted, multi-tenant Laravel 12 CRM that ships two business modes in a single codebase.

## Module boundaries

Frontend resources and Vite configuration live in `client/`; Laravel lives in
`server/`. The root environment, `database/`, `shared-constants/` and tests are
shared explicitly through the application bootstrap and Composer mappings.
`App\Foundation\Application` preserves Laravel's resource helper behavior with
views in `client/resources/views/`. `App\Core` provides the common controller,
service, repository and model contracts. Extracted actions live beside their
feature under `Concerns/`; article/template data lives under `server/app/Content/`.

Domain enums, ORM key maps, validation rules, query limits and locale dictionaries
come from `shared-constants/constants.json`. Existing public model constants are
compatibility aliases. PHP uses `App\Support\Constants`; JavaScript uses the
single `shared-constants/index.js` module.

See [container architecture](containers.md), [generated schema](database.md), and
[agent rules](../AGENTS.md) for deployment and guardrails.

## Business Modes

The workspace mode is selected during installation or under **Settings > General > Business Mode**. Modules belonging to the inactive mode are hidden by middleware (`RequireBusinessMode`), not removed.

| Aspect | Wholesaling (`wholesale`, default) | Real Estate Agent / Broker (`realestate`) |
|---|---|---|
| Pipeline stages | Prospecting -> Dispositions -> Assigned -> Closing | Listing Agreement -> Active Listing -> Showing -> Closing |
| Revenue field | Assignment fee | Commission |
| Property tools | ARV/MAO worksheet, distress markers, repair costs | List price, listing status, days on market |
| Modules | Disposition Room, buyer matching, list stacking | Listings, Showings, Open Houses |
| Roles | Acquisition Agent, Disposition Agent, Field Scout | Listing Agent, Buyers Agent |

Switching modes does not migrate existing stage or status strings. Settings displays the number of affected leads and deals before confirming; take a database backup before switching.

The **Disposition Room** (wholesale mode) is opened per deal from the deal detail page via the **Disposition Room** button.

## Multi-Tenancy & Access Control

- **Tenant Isolation:** `App\Models\Scopes\TenantScope` automatically scopes Eloquent queries by `tenant_id` from the authenticated user (web) or `X-API-Key` tenant (API). `TenantMiddleware` verifies the tenant is `active`, sets locale, shares business mode terminology with Blade views, and applies per-tenant SMTP configuration.
- **System Roles:** `admin`, `acquisition_agent`, `disposition_agent`, `field_scout`, `agent`, `listing_agent`, `buyers_agent`.
- **Custom Roles:** Admins can define custom roles with 33 granular permissions across 9 groups under **Settings > Roles & Permissions**.

## Core Modules

- **Lead Management:** DataTables CRUD, 14 customizable statuses, 11 customizable sources, dual motivation scoring (system + AI), drag-and-drop lead photos with lightbox, inline activities, task management, DNC enforcement, and quick actions (call, email, WhatsApp `wa.me` link).
- **Lead Kanban & Distribution:** HTML5 drag-and-drop Kanban (`/leads/kanban`) and 3 distribution modes: Round Robin, Shark Tank (first claim wins), and Hybrid (claim window with database locking).
- **Property Tracking:** Linked property records, distress markers, real-time ARV/MAO calculator, `AddressNormalizationService` deduplication, and Field Scout submission form.
- **Deal Pipeline:** Accordion Kanban with drag-and-drop, 48-hour due diligence alerts, inline slide-over editing, deal document uploads, activity timeline, and transaction checklists.
- **Cash Buyer Database & Portal:** Buyer criteria (`preferred_property_types`, `preferred_zip_codes`, `preferred_states`), reliability scoring, automated deal-buyer matching, and public registration portal (`/p/{slug}`).
- **List Import & Stacking:** CSV import with column mapping UI, normalized address deduplication, and stacked-lead filtering (3+ lists).
- **Automation:** Multi-step drip sequences (`sequences:process` cron) and visual workflows (`WorkflowEngine` + `workflow:process-delays`).
- **AI Assistant (BYOK):** 19 AI features across OpenAI, Anthropic, Google Gemini, Ollama, and custom OpenAI-compatible endpoints.
- **Security & Compliance:** Pluggable 2FA (`TwoFactorProviderInterface`, built-in TOTP + recovery codes), pluggable SSO (`SsoProviderInterface`), security headers (`SecurityHeaders`), audit log (`/audit-log`), error log (`/error-logs`), DNC/TCPA enforcement, and GDPR JSON export & anonymization.
- **Internationalization:** `TenantFormatHelper` (`Fmt` alias) supporting 38 currencies, 50 countries, 50+ timezones, imperial/metric units, and 7 built-in language packs (`lang/*.json`) with an inline Language Editor.

## Plugin Architecture

Plugins live in `server/plugins/<slug>/` with a `plugin.json` manifest and `src/Plugin.php` extending `App\Plugins\BasePlugin`. See [plugin-development.md](plugin-development.md) for the full guide.

| Hook | Fired When | Payload |
|---|---|---|
| `lead.created` | New lead created | `Lead $lead` |
| `lead.updated` | Lead record updated | `Lead $lead` |
| `lead.status_changed` | Lead status changes | `Lead $lead, string $oldStatus` |
| `deal.created` | New deal created | `Deal $deal` |
| `deal.stage_changed` | Deal moves to new stage | `Deal $deal, string $oldStage` |
| `activity.logged` | Activity saved to lead | `Activity $activity` |
| `buyer.notified` | Buyer notified of match | `Buyer $buyer, Deal $deal` |
| `sequence.step_executed` | Drip step fires | `Lead $lead, array $step` |

Extension points: `addMenuItem(label, route, icon)`, `addDashboardWidget(view, position)`, `addSettingsTab(label, view)`, and `registerMigrations(path)`.
