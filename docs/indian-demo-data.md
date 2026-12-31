# Indian CRM demo workspace

This is an explicit, separate demo installation named **Bharat Realty**. Default database seeding still installs essentials only. Existing tenants, users and passwords are never overwritten.

## Install

```bash
docker compose -f infrastructure/docker-compose.yml exec backend php artisan migrate --force
docker compose -f infrastructure/docker-compose.yml exec backend php artisan db:seed --class=IndianCrmDemoSeeder --force
docker compose -f infrastructure/docker-compose.yml exec backend php artisan storage:link
```

Re-running the seeder leaves a previously created demo unchanged. If its slug or administrator email belongs to another workspace, the seeder refuses to overwrite it. All database inserts run inside a transaction. Files under `storage/app/public/demo/india/avatars` are reproducible sample assets.

## Demo sign-in (available after successful seeding)

| Field | Value |
|---|---|
| Name | Om Choksi |
| Email / username | admin@bharat-demo.test |
| Password | BharatDemo@2026! |
| Other users | user001@bharat-demo.test through user199@bharat-demo.test |
| Other-user password | BharatDemo@2026! |
| Workspace | Bharat Realty |
| Business mode | Real estate agent / broker |
| Country / currency | India / INR |
| Timezone | Asia/Kolkata (UTC+05:30) |

These are deliberate shared **demo** credentials; they do not describe or reset any existing administrator's credentials.

## Records

200 users including the administrator, 400 contacts, 200 properties, 200 deals distributed across the pipeline, 200 buyers, 800 tasks, 800 activities and 100 showings. Locations include Surat, Ahmedabad, Mumbai, Pune, Bengaluru, Hyderabad, Chennai, New Delhi, Jaipur and Kochi. PIN codes and state codes correspond to those locations. Each team member owns sample contacts and tasks.

Operational fields contain names, email, phone placeholders, locality, address, budgets, property details, dates, commission figures, notes and illustrated avatars. Rupees use Indian grouping, e.g. ₹12,34,567.89. Property values are roughly ₹45 lakh–₹4.5 crore. Security secrets, proof-of-funds documents, future feedback and unsold dates are intentionally absent when not applicable; no security setup or verification evidence is fabricated.

All people and histories are fictional. Client images are locally generated illustrations, not photographs of real clients. Emails use the reserved `.test` domain and phone placeholders are deliberately nondialable. Contacts are flagged DNC, and public buyer portals, API access and AI calls remain disabled. Seeding sends no real email, SMS or webhook.

## Verification

```bash
docker compose -f infrastructure/docker-compose.yml exec backend php artisan test --filter=IndianCrmDemoSeederTest
```

The regression checks cover exact record counts, ownership isolation, preserved existing users, repeat-run behavior, admin password hashing, avatar files, populated contact fields, date ordering, commission arithmetic and Indian currency grouping.
