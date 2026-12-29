# REST API & Webhooks

InsulaCRM exposes a tenant-scoped REST API under `/api/v1/` (defined in `routes/api.php`) plus public lead capture and buyer portal endpoints.

## Authentication & Rate Limiting

- **Header:** `X-API-Key: <tenant-api-key>` (managed in **Settings > API**).
- **Rate Limit:** 60 requests per minute per API key (configured in `AppServiceProvider`).
- **Request Logging:** `ApiRequestLog` records method, path, status code, IP, user agent, and response duration in `api_logs`.
- **Interactive Docs:** Available to admins at `/api-docs` with OpenAPI JSON at `/api-docs/openapi.json`.

## API Endpoints (`/api/v1`)

| Resource | Endpoints | Notes |
|---|---|---|
| Leads | `GET /leads`, `POST /leads`, `GET /leads/{id}`, `PUT /leads/{id}` | Auto-resolves UTM sources, detects phone/email duplicates, triggers auto-distribution |
| Deals | `GET /deals`, `POST /deals`, `GET /deals/stages`, `GET /deals/{id}`, `PUT /deals/{id}` | Stage updates log activities, fire `DealStageChanged`, and trigger buyer matching |
| Buyers | `GET /buyers`, `POST /buyers`, `GET /buyers/{id}`, `PUT /buyers/{id}` | Search and filter by preferred state |
| Properties | `GET /properties`, `POST /properties`, `GET /properties/{id}`, `PUT /properties/{id}` | Normalizes addresses via `AddressNormalizationService` |
| Activities | `GET /activities`, `POST /activities` | Logs lead/deal touchpoints and fires `ActivityLogged` |
| Stats | `GET /stats` | Tenant KPIs, active pipeline by stage, source breakdown, 6-month trends |
| Client Map | `GET /admin/analytics/client-map/clusters` | Geographic client clusters for admin map |

## Public Endpoints

- **Lead Capture Web Forms:** `GET /forms/{api_key}` and `POST /forms/{api_key}` (throttled to 10 requests/min).
- **Public Buyer Portal:** `GET /p/{slug}`, `POST /p/{slug}/register` (10 requests/min), `GET /p/{slug}/registered`, `GET /p/{slug}/properties`.
- **iCal Feed:** `GET /calendar/feed/{token}.ics`.

## Outbound Webhooks

Configured under **Settings > Webhooks** and dispatched asynchronously via `App\Jobs\DispatchWebhook`:

- **Events:** `lead.created`, `lead.updated`, `deal.stage_changed`, or wildcard `*`.
- **Signing:** `X-Webhook-Signature` header containing HMAC-SHA256 of the JSON payload using the webhook secret, plus `X-Webhook-Event`.
- **Reliability:** Retries 3 times with `[10, 60, 300]` second backoff; auto-disables after 10 consecutive failures.
