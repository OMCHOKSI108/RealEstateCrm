# Editorial frontend

The existing Blade layouts, Bootstrap/Tabler components, routes, form actions and API contracts remain in place.

- `public/css/crm-theme.css`: warm paper, charcoal and muted olive tokens, quiet borders, light typography, neutral dark mode.
- `public/css/editorial.css`: alternating property compositions, authenticated galleries, authentication layouts and dashboard refinements.
- `public/css/buyer-portal.css`: public portal navigation, split photographic introduction, property index and registration/confirmation layouts.
- Fonts: Raleway 300 for display headings, Jost 400 for body copy, Cormorant Garamond for addresses and selected editorial accents. Google Fonts is loaded by `layouts._fonts`; system fallbacks work without it.
- Company theme settings continue to override the default accent.

## Photography

Authenticated property pages use existing lead uploads, eager-loaded in `PropertyController`. Missing photography has an explicit empty state; unrelated stock photos are never substituted for a listing. Public buyer portals do not expose private lead uploads.

The public introduction and authentication pages use atmospheric brand photography by Alex Geerts, [an alpine cabin near Tofino](https://unsplash.com/photos/sHaEWugVo9s), available under the [Unsplash License](https://unsplash.com/license). This is brand imagery, not an advertised listing. The image is served from Unsplash with responsive sources; the layout and forms remain usable if external images or fonts are blocked. Replace `layouts._editorial-photograph` to use your own licensed brand image.

## Clearing sample workspaces

Preview all workspaces explicitly marked as demo:

```bash
docker compose -f infrastructure/docker-compose.yml exec backend php artisan crm:clear-demo-data --all-demo
```

Apply the cleanup:

```bash
docker compose -f infrastructure/docker-compose.yml exec backend php artisan crm:clear-demo-data --all-demo --force
```

Use `--tenant=ID` instead of `--all-demo` to limit cleanup to one marked workspace. Unmarked workspaces are rejected. This deletes business records (including manually added records within a demo workspace) and the known sample teammates. Administrator accounts, real team accounts, company profile/settings and other workspaces are retained. The cleanup is idempotent; previously cleared workspaces are no longer marked as demo. It does not remove files from disk or delete arbitrary test accounts in unmarked workspaces.

## Validation

The bind-mounted Docker PHP configuration now revalidates source changes. Rebuild/recreate an existing app container to load the revised OPcache configuration and entrypoint ownership fix:

```bash
docker compose -f infrastructure/docker-compose.yml up -d --build app
```

The content security policy allows only the existing asset CDN plus Google Fonts for typography and Unsplash for brand imagery. Application connections and scripts keep their existing restrictions.

```bash
php server/artisan test --filter='EditorialPropertyViewsTest|ClearDemoWorkspaceDataTest|WorkspaceOnboardingTest'
```

Check login/register, onboarding, settings, filtered property results, a property with and without photographs, the public portal and its registration confirmation. Review at 375px, 768px and 1440px widths, including dark mode and keyboard focus. No JavaScript animation or layout transformation is required for the editorial compositions. The service-worker cache version is bumped so existing installations fetch the updated styles.
