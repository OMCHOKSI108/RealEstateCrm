# Configuration Reference

Environment configuration is defined in `.env.example`. Copy it to `.env` before booting the application.

## Environment Variables

| Group | Key | Default | Description |
|---|---|---|---|
| App | `APP_ENV` | `production` | Application environment (`local`, `testing`, `production`) |
| App | `APP_KEY` | *(empty)* | Required encryption key (`php server/artisan key:generate`) |
| App | `APP_DEBUG` | `false` | Enable debug output (`false` in production) |
| App | `APP_URL` | `http://localhost` | Base application URL |
| Admin | `SUPER_ADMIN_USERNAME` | *(empty)* | Initial super admin email (`php server/artisan app:sync-super-admin`) |
| Admin | `SUPER_ADMIN_PASSWORD` | *(empty)* | Initial super admin password |
| Database | `DB_CONNECTION` | `pgsql` | Driver (`pgsql`, `mysql`, or `sqlite`) |
| Database | `DB_HOST` | `127.0.0.1` | Database host (`postgres` inside Docker Compose) |
| Database | `DB_PORT` | `5432` | Database port (`5432` for PostgreSQL, `3306` for MySQL) |
| Database | `DB_DATABASE` | `rrrgroupcrm` | Database name |
| Database | `DB_USERNAME` | `postgres` | Database username |
| Database | `DB_PASSWORD` | `postgres` | Database password |
| Session | `SESSION_DRIVER` | `file` | Session backend (`file`, `database`, `redis`, `array`) |
| Session | `SESSION_LIFETIME` | `120` | Session timeout in minutes |
| Session | `SESSION_ENCRYPT` | `true` | Encrypt session payloads |
| Session | `SESSION_SECURE_COOKIE` | `true` | Require HTTPS for session cookies (set `false` for HTTP localhost) |
| Queue | `QUEUE_CONNECTION` | `sync` | Queue driver (`sync`, `database`, `redis`) |
| Cache | `CACHE_STORE` | `file` | Cache driver (`file`, `database`, `redis`) |
| Redis | `REDIS_HOST` | `127.0.0.1` | Redis host (`redis` inside Docker Compose) |
| Redis | `REDIS_PORT` | `6379` | Redis port |
| Mail | `MAIL_MAILER` | `log` | Default mailer (`log`, `smtp`) |
| Mail | `MAIL_HOST` | `127.0.0.1` | Fallback SMTP host (overridden per tenant in Settings) |
| Mail | `MAIL_PORT` | `2525` | Fallback SMTP port |
| Mail | `MAIL_FROM_ADDRESS` | `hello@example.com` | Default sender email |
| Storage | `FILESYSTEM_DISK` | `local` | Default disk (`local` or `s3`) |
| Storage | `AWS_ACCESS_KEY_ID` | *(empty)* | S3 access key when using `s3` |
| Storage | `AWS_SECRET_ACCESS_KEY` | *(empty)* | S3 secret key when using `s3` |
| Storage | `AWS_DEFAULT_REGION` | `us-east-1` | S3 region |
| Storage | `AWS_BUCKET` | *(empty)* | S3 bucket name |

## In-App Tenant Settings

Admins configure workspace behavior under **Settings**:

- **General:** Company name, country, timezone, currency, date format, measurement system, language, and business mode.
- **Notifications:** Per-type email toggles (lead assigned, deal stage changed, due diligence warning, buyer match, team invite, sequence email).
- **Team:** Invite members, assign system or custom roles, activate/deactivate, impersonate.
- **Distribution:** Round Robin, Shark Tank, or Hybrid claim window and timezone routing.
- **Lead Sources & Custom Fields:** Manage lead statuses, sources (with monthly cost), property types, activity types, and conditions.
- **API & Webhooks:** Manage `X-API-Key`, embeddable web forms, and outbound webhook subscriptions.
- **AI:** Select provider (OpenAI, Anthropic, Gemini, Ollama, Custom), set API key and model, and test connection.
- **Email:** Per-tenant SMTP host, port, encryption, credentials, and test email.
- **Compliance & Integrations:** DNC list, timezone restrictions, 2FA enforcement, SSO providers, GDPR export/erasure.
- **Languages & System:** Inline translation editor, system health check, and update ZIP upload.

## Demo Data Seeders

- **US Wholesale Demo:** `php server/artisan db:seed --class=DemoWorkspaceSeeder` (Admin: `admin@demo.com` / `password`).
- **Indian Real Estate Demo:** `php server/artisan db:seed --class=IndianCrmDemoSeeder` (Admin: `admin@bharat-demo.test` / `BharatDemo@2026!`; see [indian-demo-data.md](indian-demo-data.md)).
