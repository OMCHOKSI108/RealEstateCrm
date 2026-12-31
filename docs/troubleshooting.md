# Troubleshooting

## Redirected to `/install` on Every Request
- `CheckInstalled` treats a missing `.env` or `storage/installed.lock` as an uninstalled instance and redirects authenticated routes to `/install`.
- Copy `.env.example` to `.env` and run `php server/artisan key:generate`. If the database already contains tenant and user records, the app recreates `storage/installed.lock` automatically.

## Redirected to `/onboarding` After Login
- `RequireWorkspaceSetup` redirects admin users with `onboarding_completed = false` to `/onboarding`. Complete the company profile step or mark `onboarding_completed = true` on the admin user.

## Subfolder Deployments (`/demo`, `/crm`)
- Pointing a domain/subdomain directly to `server/public/` is recommended. For subfolder installs, the public URL must resolve to `https://example.com/demo` (not `/demo/public`). See [installation.md](installation.md) for Apache Alias and Nginx rewrite rules.

## Vite / CSS Conflicts with Tabler Sidebar
- Tailwind CSS v4 generates `.collapse { visibility: collapse; }` which conflicts with Tabler/Bootstrap `.navbar-collapse`. `resources/css/app.css` overrides `.collapse { visibility: visible; }`; if you edit CSS, rebuild with `npm run build --prefix client`.

## PHPUnit Requires GD Extension
- Image upload tests (such as `WorkspaceOnboardingTest`) use `UploadedFile::fake()->image()` and require the PHP `gd` extension (`php8.2-gd`).
