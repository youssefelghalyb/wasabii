# Wassabii — website, admin dashboard & client portal

Laravel 13 · nwidart/laravel-modules · Tailwind CSS v4 (`@tailwindcss/vite`) · Vite

Wassabii does two things: **software** (apps, ERP, web platforms) and **studios** (podcast hosting, filming, editing).
This app contains the public website, the admin/team dashboard and a client portal.

## Modules (`Modules/`)

| Module | Responsibility |
| --- | --- |
| **Core** | Shared domain: models, enums, traits, **services**, migrations, seeders, auth (login / password reset / profile), `role:` middleware, branded email layout + mailables, UI components (`<x-core::…>`) |
| **Website** | Public pages: Home, About, Services, Projects, Contact (+ inquiry form) |
| **Admin** | Staff dashboard: clients, projects (phases/tasks/updates), client requests, invoices, payments, inquiries, website projects, team |
| **Client** | Client portal: overview, project plan & progress, change requests, invoices, payments |

Architecture: thin controllers → **FormRequests** → **services** (`Modules/Core/app/Services`) → Eloquent models.
Reusable **traits**: `HasSlug`, `LogsActivity`, `BelongsToClient`, `HasRole`, `EnumHelpers`.

## Setup

```bash
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install && npm run build      # or: npm run dev
php artisan serve
```

Demo logins (local seed, password `password`): `admin@wassabii.test` (admin), `team@wassabii.test` (team), `client@acme.test` (client).

## How the client flow works

1. A visitor submits the contact form → an **Inquiry** appears in the admin dashboard and both sides get an email.
2. After the contract is signed, admin creates the **Client** (with "Open client dashboard" ticked) → the contact receives a *Set your password* email.
3. Admin creates a **Project**, optionally from the software/studio phase template, then plans phases & tasks and posts updates.
4. The client follows progress, sends **requests** (update / change / bug / question) and sees **invoices & payments**.
5. Admin responds to requests (with optional estimate), issues invoices and records payments; the client is emailed each time.

Emails use `MAIL_MAILER=log` by default — configure SMTP in `.env` for real delivery. Run `php artisan schedule:work` (or a cron) so unpaid invoices are flagged overdue daily (`wasabii:mark-overdue`).

## AI Outreach module (`Modules/Outreach`)

Admin → **Outreach**: import companies from Excel/CSV, research each one with AI, generate a validated landing-page concept, publish a secret preview link and draft an outreach email.

**Safety: email is local-test-only.** Every outreach email is delivered only to `OUTREACH_TEST_RECIPIENT` through a local mailer (`log`, `array`, or SMTP to localhost/Mailpit-style hosts). Sending is refused when `OUTREACH_TEST_MODE` is not `true`, when the recipient is invalid, or when the mailer looks like a real SMTP service. The contact's real address is stored (`intended_recipient`) but never used for delivery. There is no production sending mode.

Environment (see `.env.example`): `OUTREACH_TEST_MODE`, `OUTREACH_TEST_RECIPIENT`, `OUTREACH_MAILER`, `OUTREACH_ALLOWED_MAIL_HOSTS`, `AI_PROVIDER`, `GEMINI_API_KEY`, `GEMINI_MODEL`, `GEMINI_MAX_RETRIES`, `GEMINI_TIMEOUT`, `AI_DAILY_REQUEST_LIMIT`, `AI_MAX_CONCURRENT_REQUESTS`, `AI_ENABLE_WEB_RESEARCH`. Keys live in the environment only.

Local mail testing (example with Mailpit on the default port): `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025`, then open the Mailpit UI to see messages. With `MAIL_MAILER=log`, messages are written to `storage/logs/laravel.log`.

Queues: set `QUEUE_CONNECTION=database`, run `php artisan queue:work --tries=4`. With `sync` (default) everything runs inline.

Tests (fake AI, no key needed): `php artisan test --filter=Outreach` or `vendor/bin/phpunit Modules/Outreach/tests`.

## Tests

```bash
php artisan test
```
