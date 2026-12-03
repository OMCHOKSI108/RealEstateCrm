#!/usr/bin/env python3
"""Create the requested 30 focused commits and push to the verified GitHub remote.

Preview: python3 scripts/commit-and-push-30.py
Execute: python3 scripts/commit-and-push-30.py --run
No force pushes, branch switches, resets, dependency installs or secret files.
"""
import argparse
import json
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
REMOTE = "https://github.com/OMCHOKSI108/RealEstateCrm.git"
BATCHES = json.loads(r'''[
  [
    "build: exclude runtime storage from Docker context",
    [
      ".dockerignore"
    ]
  ],
  [
    "feat: configure administrator identity from environment",
    [
      ".env.example",
      "config/super_admin.php",
      "app/Console/Commands/SyncSuperAdminFromEnv.php"
    ]
  ],
  [
    "feat: add avatar paths to CRM people",
    [
      "database/migrations/2026_12_04_000001_add_avatar_paths_to_people.php",
      "app/Models/User.php",
      "app/Models/Lead.php",
      "app/Models/Buyer.php"
    ]
  ],
  [
    "feat: identify demo workspaces in tenant settings",
    [
      "app/Models/Tenant.php"
    ]
  ],
  [
    "refactor: make demo workspace seeding explicit",
    [
      "database/seeders/DatabaseSeeder.php",
      "database/seeders/DemoDataSeeder.php",
      "database/seeders/DemoWorkspaceSeeder.php"
    ]
  ],
  [
    "feat: clear demo records with tenant isolation",
    [
      "app/Services/DemoWorkspaceService.php",
      "app/Services/CacheService.php"
    ]
  ],
  [
    "test: cover guarded demo cleanup command",
    [
      "app/Console/Commands/ClearDemoWorkspaceData.php",
      "tests/Feature/ClearDemoWorkspaceDataTest.php"
    ]
  ],
  [
    "feat: add searchable timezone picker with UTC offsets",
    [
      "resources/views/components/timezone-picker.blade.php",
      "public/js/timezone-picker.js"
    ]
  ],
  [
    "feat: require workspace setup for new administrators",
    [
      "app/Http/Middleware/RequireWorkspaceSetup.php",
      "bootstrap/app.php",
      "app/Http/Controllers/Auth/LoginController.php",
      "app/Http/Controllers/OnboardingController.php",
      "app/Http/Controllers/SettingsController.php",
      "routes/web.php"
    ]
  ],
  [
    "feat: introduce company and team onboarding steps",
    [
      "resources/views/onboarding/index.blade.php",
      "resources/views/onboarding/partials/company.blade.php",
      "resources/views/onboarding/partials/team.blade.php",
      "resources/views/onboarding/partials/demo.blade.php"
    ]
  ],
  [
    "test: cover onboarding authorization and workspace lifecycle",
    [
      "tests/Feature/WorkspaceOnboardingTest.php"
    ]
  ],
  [
    "style: configure Raleway Jost and Cormorant typography",
    [
      "resources/views/layouts/_fonts.blade.php",
      "resources/css/app.css"
    ]
  ],
  [
    "feat: add licensed editorial photography and asset policy",
    [
      "resources/views/layouts/_editorial-photograph.blade.php",
      "app/Http/Middleware/SecurityHeaders.php"
    ]
  ],
  [
    "feat: display user and client avatars in CRM lists",
    [
      "resources/views/components/person-avatar.blade.php",
      "resources/views/leads/index.blade.php",
      "resources/views/buyers/index.blade.php",
      "resources/views/settings/index.blade.php"
    ]
  ],
  [
    "feat: add property photograph and empty state component",
    [
      "resources/views/components/property-photograph.blade.php"
    ]
  ],
  [
    "style: centralize elevated light and dark CRM surfaces",
    [
      "public/css/crm-theme.css",
      "public/css/mobile.css",
      "resources/views/layouts/_company-theme.blade.php"
    ]
  ],
  [
    "fix: constrain editorial authentication layout to viewport",
    [
      "public/css/editorial.css"
    ]
  ],
  [
    "refactor: apply shared styles to application layouts",
    [
      "resources/views/layouts/app.blade.php",
      "resources/views/layouts/auth.blade.php"
    ]
  ],
  [
    "style: refine login registration and two factor screens",
    [
      "resources/views/auth/login.blade.php",
      "resources/views/auth/register.blade.php",
      "resources/views/auth/two-factor-challenge.blade.php"
    ]
  ],
  [
    "perf: eager load photographs for property views",
    [
      "app/Http/Controllers/PropertyController.php"
    ]
  ],
  [
    "style: introduce editorial property collection layout",
    [
      "resources/views/properties/index.blade.php"
    ]
  ],
  [
    "feat: add authenticated property gallery with privacy tests",
    [
      "resources/views/properties/show.blade.php",
      "tests/Feature/EditorialPropertyViewsTest.php"
    ]
  ],
  [
    "style: refine buyer portal and registration confirmation",
    [
      "public/css/buyer-portal.css",
      "resources/views/buyer-portal/show.blade.php",
      "resources/views/buyer-portal/registered.blade.php"
    ]
  ],
  [
    "style: align public lead capture forms with CRM typography",
    [
      "resources/views/forms/lead-capture.blade.php",
      "resources/views/forms/lead-capture-thanks.blade.php"
    ]
  ],
  [
    "style: unify calendar pipeline and kanban theme surfaces",
    [
      "resources/views/calendar/index.blade.php",
      "resources/views/deals/pipeline.blade.php",
      "resources/views/leads/kanban.blade.php"
    ]
  ],
  [
    "style: refine dashboard hierarchy and empty workspace guidance",
    [
      "resources/views/dashboard/index.blade.php"
    ]
  ],
  [
    "feat: seed Indian demo workspace with 200 users",
    [
      "database/seeders/IndianCrmDemoSeeder.php",
      "database/seeders/IndianDemoFixtures.php",
      "database/seeders/IndianDemoRecords.php",
      "tests/Feature/IndianCrmDemoSeederTest.php"
    ]
  ],
  [
    "feat: format rupees with Indian digit grouping",
    [
      "app/Helpers/TenantFormatHelper.php",
      "docs/indian-demo-data.md"
    ]
  ],
  [
    "fix: preserve workspace ownership and refresh cached assets",
    [
      "docker/php/entrypoint.sh",
      "docker/php/local.ini",
      "public/service-worker.js"
    ]
  ],
  [
    "docs: document frontend changes and batch publishing workflow",
    [
      "README.md",
      "docs/frontend-design.md",
      "scripts/commit-and-push-30.py"
    ]
  ]
]''')


def git(*args, capture=True):
    result = subprocess.run(["git", *args], cwd=ROOT, text=True,
                            stdout=subprocess.PIPE if capture else None, check=True)
    return result.stdout.strip() if capture else ""


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--run", action="store_true", help="Create commits and push; otherwise preview only")
    args = parser.parse_args()
    branch = git("branch", "--show-current")
    if branch != "main" or git("remote", "get-url", "--push", "origin") != REMOTE:
        raise SystemExit("Expected main and the verified RealEstateCrm GitHub remote. Nothing changed.")
    if git("diff", "--cached", "--name-only"):
        raise SystemExit("The index already has staged changes. Commit or unstage them before running this script.")
    git("diff", "--check")
    paths = [path for _, files in BATCHES for path in files]
    assert len(BATCHES) == 30 and len(paths) == len(set(paths))
    changed = set(git("diff", "--name-only").splitlines())
    changed.update(git("ls-files", "--others", "--exclude-standard").splitlines())
    unexpected = changed - set(paths)
    if unexpected:
        raise SystemExit("Unlisted changes found; refusing to omit or publish them: " + ", ".join(sorted(unexpected)))
    if not changed:
        print("No pending changes. Nothing committed or pushed.")
        return
    for number, (message, files) in enumerate(BATCHES, 1):
        pending = sorted(changed.intersection(files))
        print(f"{number:02}/30 {message} ({len(pending)} changed files)", flush=True)
    print(f"Destination: {REMOTE} branch {branch}", flush=True)
    if not args.run:
        print("Preview only. Add --run to create the commits and push.")
        return
    created = 0
    for message, files in BATCHES:
        pending = sorted(changed.intersection(files))
        if not pending:
            continue  # Already committed on an earlier interrupted run; never create empty commits.
        git("add", "--", *pending)
        git("commit", "-m", message, capture=False)
        created += 1
    if git("status", "--porcelain"):
        raise SystemExit("Working tree changed during commits. Push stopped; inspect git status.")
    git("push", "origin", "HEAD:main", capture=False)
    git("fetch", "origin", "main", capture=False)
    if git("rev-parse", "HEAD") != git("rev-parse", "origin/main"):
        raise SystemExit("Push completed, but remote HEAD changed. Inspect before further publishing.")
    print(f"Verified GitHub main at {git('rev-parse', '--short', 'HEAD')}; created {created} new commits.")


if __name__ == "__main__":
    try:
        main()
    except subprocess.CalledProcessError as error:
        sys.exit(error.returncode)
