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

## Tests

```bash
php artisan test
```
