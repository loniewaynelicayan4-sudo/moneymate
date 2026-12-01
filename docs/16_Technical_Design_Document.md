---
title: "Technical Design Document"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-16"
version: "1.0"
status: "Final"
---

## 1. Introduction

### 1.1 Purpose

This document describes how MoneyMate is built. It covers the architecture, the data model, the interfaces, the security model, and the deployment approach. It is the reference for the backend developer, the frontend developer, and the tester.

### 1.2 Scope

The design covers the Laravel web application at `http://moneymate.localhost`, its MySQL database, the scheduled commands, the notification system, and the optional Google integration. It does not cover a native mobile app, public cloud hosting, or bank feeds.

### 1.3 Definitions

| Term | Meaning |
|---|---|
| Transaction | One income or expense record owned by one user |
| Category | A label for a transaction, either a shared default or a user's own |
| Budget | A monthly spending limit for one category |
| Savings goal | A target amount with contributions |
| Recurring transaction | A rule that posts a transaction on a schedule |
| Insight | An automatically generated observation about spending |
| Policy | A Laravel authorisation class that scopes a model to its owner |

### 1.4 References

- MM-05 Business Requirements Document
- MM-17 Test Plan
- MM-13 Risk Register
- Laravel 13 documentation and the installed `composer.lock`

### 1.5 Document Overview

Sections 2 to 4 describe the system and its data. Sections 5 to 7 describe interfaces, components, and security. Sections 8 to 12 describe performance, errors, deployment, testing, and the implementation plan.

## 2. System Overview

### 2.1 Context

MoneyMate is a single-tenant, multi-user web application. A student registers, signs in, and manages only their own financial records. The system runs on the local Laragon stack. The only external services are Google OAuth and Google Calendar (optional) and an SMTP or local mail catcher for the weekly summary.

```text
Student browser
      |
      v
Laravel application (routes -> controllers -> models -> MySQL)
      |                         |
      |                         +--> Scheduler (insights, recurring, weekly mail)
      |                         +--> Queue (mail and notifications)
      +--> Google OAuth / Calendar (optional)
```

### 2.2 Design Goals

1. Correct money arithmetic: use decimal columns, never floating point for stored amounts.
2. Strict data isolation: every user-owned record is scoped to the signed-in user.
3. Clear separation: controllers orchestrate, models hold rules, form requests validate.
4. Predictable scheduling: idempotent commands that do not double-post.
5. Simple local operation: one command starts the app, one command runs migrations.

### 2.3 Assumptions and Constraints

- PHP 8.4.1 or later; the installed runtime is PHP 8.5.
- Laravel 13 (`composer.json` requires `^13.17`; the installed framework is 13.43.0).
- MySQL through Laragon; the database is local to the development machine.
- Timezone `Asia/Manila` for schedules and display.
- No paid hosting, domain, or third-party subscription.

## 3. System Architecture

### 3.1 Architectural Overview

MoneyMate follows Laravel's model-view-controller structure with supporting services:

- **Routes** (`routes/web.php`) map URLs to controller actions and apply middleware.
- **Controllers** (`app/Http/Controllers`) validate input, call models and services, and return views or redirects.
- **Form requests** validate input before a controller runs.
- **Models** (`app/Models`) hold relationships, scopes, and domain rules.
- **Policies** authorise access to user-owned records.
- **Notifications** (`app/Notifications`) build in-app alerts and the weekly mail.
- **Scheduled commands** (`routes/console.php`) generate insights, post recurring entries, and send summaries.
- **Blade views** render the screens and charts.

### 3.2 Component Diagram

```text
Browser
  |
  v
routes/web.php  --middleware(auth, verified, throttle)-->  Controllers
                                                              |
        +-----------------+-----------------+-----------------+
        |                 |                 |                 |
   Form Requests      Models            Policies        Notifications
        |                 |                 |                 |
        +----------> MySQL database <------+-----------------+
                          ^
                          |
                  Scheduled commands (scheduler)
```

### 3.3 Deployment Diagram

```text
Windows host
  Laragon
    Apache/Nginx  -->  public/index.php  -->  Laravel
    MySQL 8        -->  moneymate database
    PHP 8.5 CLI    -->  php artisan serve / scheduler / queue
  Browser          -->  http://moneymate.localhost
```

### 3.4 Technology Stack

| Layer | Technology | Version |
|---|---|---|
| Language | PHP | 8.4.1+ (installed 8.5) |
| Framework | Laravel | 13 (installed 13.43.0) |
| Database | MySQL | Laragon default |
| Front end | Blade, CSS, JavaScript | Bundled with the app |
| Charts | Chart.js | As used in the dashboard and report views |
| Mail | Laravel Mail | SMTP or local mail catcher |
| Tests | PHPUnit | Installed with Laravel |
| Formatting | Laravel Pint | Installed with Laravel |
| Server | Laragon | Local development |

## 4. Data Architecture

### 4.1 Data Model

The core entities and relationships:

```text
User 1---1 UserSetting
User 1---* Category
User 1---* Transaction *---1 Category
User 1---* Budget *---1 Category
User 1---* SavingsGoal 1---* SavingsContribution
User 1---* RecurringTransaction *---1 Category
User 1---1 UserGoogleAccount
User 1---* GoogleCalendarEvent *---1 Transaction
User 1---* DatabaseNotification
```

### 4.2 Database Design

#### users

Extends the default Laravel user table with profile fields. Holds name, email, password, and timestamps.

#### user_settings

| Column | Type | Notes |
|---|---|---|
| user_id | foreign key, unique | One row per user, cascades on delete |
| default_currency | char(3) | Default `PHP` |
| country_code | char(2) | Default `PH` |
| date_format | varchar(20) | Default `MMM DD, YYYY` |
| timezone | varchar(64) | Default `Asia/Manila` |
| weekly_summary_enabled | boolean | Default true |
| two_step_enabled | boolean | Default false |
| opening_balance | decimal(12,2) | Default 0 |
| opening_balance_date | date, nullable | Start of the opening balance |

#### categories

| Column | Type | Notes |
|---|---|---|
| user_id | foreign key, nullable | Null means a shared system category |
| name | varchar(60) | Category label |
| type | varchar(10) | `income` or `expense` |
| color | char(7), nullable | Hex colour |
| icon | varchar(40), nullable | Icon key |
| is_system | boolean | True for shared defaults |
| sort_order | smallint | Display order |

Unique on `(user_id, type, name)`; indexed on `(type, is_system)`.

#### transactions

| Column | Type | Notes |
|---|---|---|
| user_id | foreign key | Owner, cascades on delete |
| category_id | foreign key, nullable | Null on category delete |
| type | varchar(10) | `income` or `expense` |
| amount | decimal(12,2) | Stored amount |
| currency | char(3) | Default `PHP` |
| occurred_on | date | Transaction date |
| description | varchar(200), nullable | Free text |
| is_private | boolean | Default false |

Indexed on `(user_id, occurred_on)`, `(user_id, type, occurred_on)`, and `(user_id, category_id)`. Soft deletes are enabled.

#### budgets

| Column | Type | Notes |
|---|---|---|
| user_id | foreign key | Owner |
| category_id | foreign key | Budgeted category |
| month | date | First day of the budget month |
| amount | decimal(12,2) | Limit |

Unique on `(user_id, category_id, month)`; indexed on `(user_id, month)`.

#### recurring_transactions

| Column | Type | Notes |
|---|---|---|
| user_id | foreign key | Owner |
| category_id | foreign key, nullable | Null on category delete |
| type | varchar(10) | `income` or `expense` |
| amount | decimal(12,2) | Amount to post |
| currency | char(3) | Default `PHP` |
| frequency | varchar(10) | `daily`, `weekly`, or `monthly` |
| next_run_on | date | Next due date |
| last_run_on | date, nullable | Last posted date |
| end_on | date, nullable | Optional stop date |
| description | varchar(200), nullable | Free text |
| is_active | boolean | Default true |

Indexed on `(user_id, next_run_on)`.

#### savings_goals

| Column | Type | Notes |
|---|---|---|
| user_id | foreign key | Owner |
| name | varchar(120) | Goal name |
| target_amount | decimal(12,2) | Target |
| saved_amount | decimal(12,2) | Default 0 |
| target_date | date, nullable | Optional deadline |
| description | varchar(500), nullable | Free text |
| is_completed | boolean | Default false |
| completed_at | timestamp, nullable | Completion time |

Indexed on `(user_id, is_completed)`.

#### savings_contributions

| Column | Type | Notes |
|---|---|---|
| savings_goal_id | foreign key | Goal, cascades on delete |
| amount | decimal(12,2) | Contribution |
| contributed_on | date | Date |
| note | varchar(200), nullable | Free text |

#### user_google_accounts

| Column | Type | Notes |
|---|---|---|
| user_id | foreign key, unique | One Google link per user |
| google_id | varchar, unique | Google account id |
| email | varchar | Google email |
| access_token | text | Token |
| refresh_token | text, nullable | Refresh token |
| token_expires_at | timestamp, nullable | Expiry |
| scopes | json, nullable | Granted scopes |

#### google_calendar_events

| Column | Type | Notes |
|---|---|---|
| user_id | foreign key | Owner |
| transaction_id | foreign key | Synced transaction |
| google_event_id | varchar | Calendar event id |
| synced_at | timestamp | Last sync |

Unique on `(user_id, transaction_id)` to prevent duplicate events.

#### notifications

The default Laravel notifications table, read through the `DatabaseNotification` model. Each notification exposes a payload, title, message, icon, URL, advice, severity, and a stable `key` used for de-duplication.

### 4.3 Data Flow

**Recording a transaction**

1. The user submits the transaction form.
2. `StoreTransactionRequest` validates amount, type, category, and date.
3. `TransactionController@store` creates the row for the signed-in user.
4. `TransactionAlertEvaluator` checks the amount and the resulting balance.
5. One alert is created for a large transaction and one for a low balance, each with a stable key.
6. The dashboard recalculates the month's totals on the next request.

**Posting a recurring transaction**

1. The scheduler runs `recurring:post-due` hourly.
2. The `due()` scope selects active rules with `next_run_on` on or before today.
3. `recordTransaction()` creates the transaction and advances the next run date.
4. The user receives a `RecurringTransactionPosted` notification.
5. The loop runs at most twelve times per rule per execution to avoid runaway posting.

**Weekly summary**

1. The scheduler runs `reports:send-weekly-summaries` on Monday at 08:00 Asia/Manila.
2. Users with `weekly_summary_enabled` are selected in chunks.
3. The previous week's income, expenses, and count are calculated.
4. `WeeklySummary` mail is queued to each opted-in user.

## 5. Interface Specifications

### 5.1 User Interfaces (Routes and Screens)

| Screen | Route | Controller |
|---|---|---|
| Login | `GET /login` | `AuthenticatedSessionController@create` |
| Register | `GET /register` | `RegisteredUserController@create` |
| Forgot password | `GET /forgot-password` | `PasswordResetLinkController@create` |
| Reset password | `GET /reset-password/{token}` | `NewPasswordController@create` |
| Dashboard | `GET /dashboard` | `DashboardController@index` |
| Notifications | `GET /notifications` | `NotificationController@index` |
| Transactions | `GET /transactions` | `TransactionController@index` |
| Add transaction | `GET /transactions/create` | `TransactionController@create` |
| Edit transaction | `GET /transactions/{transaction}/edit` | `TransactionController@edit` |
| Reports | `GET /reports` | `ReportController@index` |
| Export CSV | `GET /reports/export` | `ReportController@export` |
| Settings | `GET /settings` | `SettingsController@edit` |
| Profile | `GET /profile` | `ProfileController@edit` |
| Google connect | `GET /auth/google/redirect` | `GoogleAuthController@redirect` |
| Google callback | `GET /auth/google/callback` | `GoogleAuthController@callback` |

Budgets, categories, recurring transactions, and savings goals are handled through their controllers and the screens that host them.

### 5.2 API Specifications

MoneyMate is a server-rendered application and does not expose a public JSON API. Form submissions use POST, PUT, and DELETE with CSRF protection. The CSV export is a streamed download from `GET /reports/export`.

### 5.3 External Interfaces

| Interface | Purpose | Failure behaviour |
|---|---|---|
| Google OAuth | Sign-in and Calendar access | Show an error, keep the local account usable |
| Google Calendar | Create one event per synced transaction | Record the failure, allow retry |
| SMTP or mail catcher | Weekly summary | Log the failure; do not block the app |
| MySQL | Persistence | Show a clear error; the app cannot serve data without it |

## 6. Detailed Component Design

### 6.1 Dashboard

`DashboardController@index` resolves the selected month, loads the user's transactions, computes income, expenses, and balance, and passes category totals to the chart. It must include the opening balance in the balance calculation.

### 6.2 Transactions

`TransactionController` provides index, create, store, edit, update, and destroy. Every action resolves the transaction through the signed-in user, so a guessed ID returns 404. The `Transaction` model provides `between()` and `ofType()` scopes for filtering.

### 6.3 Categories

`CategoryController` manages user categories. `Category::availableTo($user)` returns shared system categories plus the user's own. A user cannot edit or delete a system category.

### 6.4 Budgets

`BudgetController` sets one budget per category per month. The unique key prevents duplicates. The screen shows limit, spent, remaining, and an over-limit warning.

### 6.5 Savings Goals

`SavingsGoalController` creates goals and adds contributions. `SavingsGoal::addContribution()` updates `saved_amount`, marks the goal complete when the target is met, and sets `completed_at`.

### 6.6 Recurring Transactions

`RecurringTransactionController` manages rules. `RecurringTransaction::recordTransaction()` creates the transaction, updates `last_run_on`, and advances `next_run_on` according to the frequency. The scheduler calls it through `recurring:post-due`.

### 6.7 Notifications and Insights

`NotificationController` lists notifications and marks one or all as read. `InsightProvider` produces budget insights. `insights:generate-budget-insights` runs daily at 07:00 Asia/Manila and de-duplicates by key within the month.

### 6.8 Reports and Export

`ReportController@index` builds the monthly and category summaries. `ReportController@export` streams a CSV with date, type, category, description, amount, and currency. Report totals must match the transaction list.

### 6.9 Settings and Profile

`SettingsController` stores currency, country, date format, timezone, weekly summary preference, and opening balance. `ProfileController` updates the profile, changes the password, and deletes the account after password confirmation.

### 6.10 Google Integration

`GoogleAuthController` handles redirect, callback, and disconnect with a six-request-per-minute throttle. `GoogleCalendarSyncController@sync` creates one `GoogleCalendarEvent` per transaction and relies on the unique key to avoid duplicates.

## 7. Security Architecture

### 7.1 Authentication and Authorisation

Laravel session authentication protects every application route. Registration, login, logout, and password reset use the framework's built-in controllers. Authorisation uses policies and owner-scoped queries. A user must never reach another user's record by changing an ID.

### 7.2 Data Protection

- Passwords are hashed with the framework's default hasher.
- Google tokens are stored server-side and never exposed to the browser.
- Transactions have an `is_private` flag for user preference.
- No real personal or financial data appears in tests, screenshots, or documents.
- Database credentials live in `.env`, which is not committed.

### 7.3 Validation

Every write uses a form request. Rules cover required fields, amount as a positive decimal, allowed type, existing category, valid date, and reasonable ranges. Validation errors return to the form with the old input.

### 7.4 Rate Limiting

The Google redirect and callback routes are limited to six requests per minute. Authentication routes use the framework's throttle.

### 7.5 Audit and Traceability

Transactions and goals are soft-deleted where appropriate so a record can be recovered. Notifications carry a stable key so an alert is not duplicated. The test suite provides evidence for each high-priority requirement.

## 8. Performance and Scalability

### 8.1 Performance Requirements

Main pages should load in under three seconds on the local environment. Dashboard and report queries are indexed by `user_id` and `occurred_on`. Aggregates are computed per request for the selected month, which is small for a student's data set.

### 8.2 Scalability

The design supports many users through per-user scoping and chunked scheduled jobs. It is not designed for public scale; a production version would add caching, a queue worker, and a managed database.

### 8.3 Caching

No application cache is required for the MVP. Configuration and route caching can be enabled in a deployment.

### 8.4 Capacity

A student typically records tens to low hundreds of transactions per month. The schema and indexes handle this comfortably on MySQL.

## 9. Error Handling and Fault Tolerance

- Validation errors return to the form with a message and the old input.
- A missing or foreign record returns 404, not another user's data.
- Google and mail failures are caught and logged; they do not corrupt local records.
- Scheduled commands use `withoutOverlapping` and `onOneServer` so a job does not run twice.
- Recurring posting is capped at twelve iterations per rule per run to prevent runaway creation.

## 10. Deployment and DevOps

### 10.1 Local Deployment

```text
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

The application is reached at `http://127.0.0.1:8000` when served directly. The Laragon virtual host should point to the `public` directory so `http://moneymate.localhost` serves the app correctly.

### 10.2 Scheduler and Queue

```text
php artisan schedule:work
php artisan queue:work
```

In production the scheduler would be a cron entry running `php artisan schedule:run` every minute.

### 10.3 Environment Configuration

`.env` holds the application key, database credentials, mail settings, and Google client id and secret. `.env.example` documents the required keys without secrets.

### 10.4 Monitoring

The team checks the Laravel log, the scheduler output, and the queue output during testing. Failures are recorded as issues in MM-20.

## 11. Testing Strategy

- **Unit and feature tests** cover authentication, transactions, budgets, goals, recurring posting, notifications, reports, and settings.
- **Authorisation tests** attempt cross-user reads and writes.
- **Validation tests** submit empty, malformed, zero, negative, and oversized values.
- **Manual tests** cover the screens, charts, CSV export, and mail.
- **Regression tests** are rerun after every fix.

Full coverage and cases are in MM-17.

## 12. Implementation Plan

| Phase | Scope | Owner | Target |
|---|---|---|---|
| Foundation | Authentication, profile, settings, schema | Shem Casul / Thomas Bandoy | 2026-12-11 |
| Money records | Transactions, categories, balance, history | Shem Casul | 2026-12-18 |
| Planning | Budgets, goals, recurring entries | Shem Casul | 2026-12-24 |
| Insight | Dashboard, reports, charts, export | Shem Casul / Thomas Bandoy | 2026-12-22 |
| Integration | Notifications, insights, weekly mail, Google | Shem Casul | 2026-12-28 |
| Acceptance | UAT, fixes, handover | Lonie Wayne Licayan | 2026-12-31 |

## 13. Appendices

### 13.1 Architecture Decisions

| ID | Decision | Reason |
|---|---|---|
| AD-01 | Use Laravel MVC | Team familiarity and built-in auth, validation, and scheduling |
| AD-02 | Store money as `decimal(12,2)` | Avoid floating-point rounding |
| AD-03 | Scope every query by user | Prevent cross-user data exposure |
| AD-04 | Use scheduled commands, not cron scripts | Keep logic in the application and testable |
| AD-05 | Use stable notification keys | Prevent duplicate alerts |
| AD-06 | Keep Google optional | The app must work without external credentials |

### 13.2 Glossary

| Term | Meaning |
|---|---|
| CSRF | Cross-site request forgery protection |
| Policy | Authorisation rule for a model |
| Scope | A reusable query constraint |
| Queue | Deferred background work |
| Scheduler | Laravel's periodic command runner |

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Technical design completed against the implemented Laravel application | Shem Casul |
