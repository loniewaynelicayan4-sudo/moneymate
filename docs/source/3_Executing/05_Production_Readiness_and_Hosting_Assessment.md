---
title: Production Readiness and Hosting Assessment
project: MoneyMate
author: To be decided
version: 1.1
date: 2026-11-30
status: Final
---
# Purpose

This assessment records whether MoneyMate is ready to run with a live backend. It also compares free hosting options that can run the application. The result is kept in the repository so it remains available after a local machine reset.

# Scope of the Assessment

MoneyMate is a server-rendered Laravel application. It uses Blade pages, not a separate client application.

The code has no API routes. The file routes/web.php holds the application routes. The file bootstrap/app.php registers web routes, console routes, and the health check. If an external mobile or single-page client is expected, an API must be built. This assessment covers hosting the existing web application with a real database.

# Verdict

MoneyMate is a feature-complete local prototype. The application code is mature enough for a hosted MVP after a production configuration pass. It is not production-ready as-is.

The main gaps are production environment values, operational processes, mail delivery, and a few privacy behaviors. The current machine also uses the wrong PHP version by default.

# Strengths Found in the Application

- Laravel 13.43.0 with a real database schema and migrations.
- Authentication and registration flows with login throttling by email and IP.
- Ownership checks through policies for transactions, budgets, categories, recurring entries, and savings goals.
- Form requests that validate transactions, budgets, categories, savings, and settings.
- Sessions, cache, and jobs already have database migrations.
- Queued weekly summaries and scheduled commands for insights, recurring entries, and weekly mail.
- Google account linking with encrypted tokens and OAuth state validation.
- CSV reports that redact private descriptions and escape spreadsheet formulas.
- Blade templates that avoid raw output and escape chart data.
- 97 test methods covering the main feature areas.
- Demo seed data with a known password is limited to the local environment.

# Blockers Before Live Deployment

| Priority | Area | Finding | Required action |
|---|---|---|---|
| High | Runtime | Composer requires PHP 8.4.1 or later. The default command line uses PHP 8.3.37 and the application stops before it starts. PHP 8.5.13 is installed but is not first on the machine PATH. | Select PHP 8.4 or later locally and on the host. Confirm with composer check-platform-reqs. |
| High | Environment | .env.example still uses local values: APP_ENV=local, APP_DEBUG=true, an empty APP_KEY, a localhost URL, root database access, and log mail. | Create a production environment with APP_ENV=production, APP_DEBUG=false, a generated key, an HTTPS URL, secure cookies, and dedicated credentials. |
| High | Database | The example file points to local MySQL. A development SQLite file exists in the database folder. | Provision a hosted database, set the connection values, and run php artisan migrate --force. If PostgreSQL is used, update the connection settings and verify migrations. |
| High | Queue | Weekly summaries implement ShouldQueue. The queue driver is database. | Run a queue worker or use a managed queue service on the host. |
| High | Scheduler | Three scheduled commands run insights, recurring entries, and weekly summaries. Two use the Asia/Manila timezone. | Add a cron entry for php artisan schedule:run every minute. |
| High | Mail | MAIL_MAILER=log sends password resets and summaries only to logs. | Configure a real mail provider before inviting users. |
| Medium | Storage | FILESYSTEM_DISK=local and the public storage link is not present. Most hosts use an ephemeral filesystem. | Use object storage if uploads are added. |
| High | Privacy | Email verification is absent. Two-step verification is a placeholder. Account deletion leaves recurring rules, savings data, notifications, Google links, and calendar markers. | Complete these flows before storing real financial data. |
| High | Privacy | Google Calendar sync reads recent transactions without filtering the private flag and writes descriptions, amounts, and currency to an external calendar. | Respect the private flag before enabling live calendar sync. |
| Medium | Documentation | README.md is stock Laravel text. Formal documents still describe local-only hosting and leave hosting decisions open. | Add a short deployment runbook and update the affected project documents. |
| Medium | API | No routes/api.php exists. | Build and version an API if external clients are expected. |

# Free Hosting Options

| Option | Free terms | Fit for MoneyMate | Main limitation |
|---|---|---|---|
| Laravel Cloud Starter | First 31 days free, then 5 US dollars per month with 5 US dollars of usage credit. | Easiest Laravel option. Managed database, cache, queue, and scale to zero. | Not permanently free. |
| Oracle Cloud Always Free | Free forever within stated limits. | Best long-term zero-cost option. An ARM virtual machine and MySQL HeatWave can host the full stack. | Manual server setup and a more difficult signup. |
| Fly.io | A 5 US dollar monthly credit with a card. Covers small machines, volumes, and a Managed Postgres plan. | Can stay awake all month and supports a Dockerfile deployment. | Usage above the credit changes the account to pay as you go and bills the month from zero. |
| Koyeb | One free web service and one free PostgreSQL database. | Usable for a small demo. | The free database has 1 GB storage and only 5 active hours per month. A card is required. |
| Render | Free web service and free PostgreSQL. | Fine for a one-off demonstration. | The web service sleeps after 15 idle minutes and free PostgreSQL expires after 30 days. |
| Google Cloud Run | Generous always-free request and compute allowances. | Good when the application is packaged as a container. | A card is required and billing must be watched. |

Free PostgreSQL can also be hosted on Neon, with 1 GB per project and 100 compute hours per month, or on Supabase, with 500 MB and projects paused after one week of inactivity. These require changing the application from MySQL to PostgreSQL.

# Recommended Path

Use Laravel Cloud for the first 31 days to prove the deployment with the least setup work. After the trial, keep Laravel Cloud at 5 US dollars per month if managed operations are preferred.

For a permanent zero-cost backend, use Oracle Cloud Always Free with an ARM virtual machine, PHP 8.4 or later, and MySQL HeatWave. This requires manual server administration.

For managed hosting close to zero cost, use Fly.io with a card and its monthly credit. For a card-free demonstration, use Koyeb with Neon or use Render, with the understanding that Render free data expires.

# Deployment Checklist

1. Select PHP 8.4 or later on the local machine and the host.
2. Run composer check-platform-reqs.
3. Run the test suite with the correct PHP binary.
4. Create a production environment file. Never commit it.
5. Set APP_ENV=production, APP_DEBUG=false, APP_KEY, APP_URL, SESSION_SECURE_COOKIE=true, database values, mail values, and Google values.
6. Provision the hosted database and run php artisan migrate --force.
7. Build assets with npm ci and npm run build. The build output is ignored by Git, so the host must run the build.
8. Run php artisan config:cache after deployment.
9. Start a queue worker and the scheduler cron on the host.
10. Configure backups, monitoring, logs, and failed-job alerts.
11. Push the repository to the connected GitHub remote so the host can deploy from it.

# Verification Status

Two verification runs were attempted on 2026-11-30 with PHP 8.5.13. An earlier attempt with PHP 8.3.37 could not start because the installed packages require PHP 8.4.1 or later.

The first run used the MySQL connection from the local environment. MySQL was not running, so the tests failed with connection refused errors before assertions ran.

The second run forced in-memory SQLite and the other test-driver values from phpunit.xml. It completed all 97 tests. The result was 48 passed, 48 failed, and 1 errored, with 198 assertions in about 6 seconds. Most failures were HTTP 419 responses and missing session error keys, which point to a session or cross-site request forgery state problem in the test setup. One test failed because an expected notification was not found.

The suite is not green in this environment. The earlier claim of 97 passing tests must be re-verified after the test setup issue is resolved.

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-30 | First production readiness assessment and free hosting comparison | To be decided |
| 1.1 | 2026-11-30 | Recorded the two verification runs and their results | To be decided |
