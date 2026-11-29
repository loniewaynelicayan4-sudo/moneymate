---
title: Technical Design Document
project: MoneyMate
author: To be decided
version: 1.2
date: 2026-11-29
status: Draft
---
# Overview

MoneyMate is a server-rendered Laravel application. It stores personal money records for one user at a time and shows them through Blade pages.

The application is already present in the project folder. This document records the design as found in the code.

# Architecture

The application follows the model, view, controller pattern provided by Laravel. Routes in routes/web.php send requests to controllers. Controllers use form requests for validation and policies for authorization.

Services handle work that does not belong in a controller. GoogleCalendarService manages calendar operations. Notification providers decide which notices to raise.

Queued work and scheduled messages use the database queue driver. The weekly summary is sent by email.

Three scheduled Artisan commands run in routes/console.php. The insights command runs daily at 07:00 in the Asia/Manila timezone. The recurring command runs hourly and posts due entries. The weekly summary command runs every Monday at 08:00 in the Asia/Manila timezone. Each command avoids overlapping runs.

# Data Design

The database is MySQL with the name moneymate. Migrations define these tables:

| Table | Main fields or purpose |
|---|---|
| users | Name, email, password, student ID, school, avatar path, soft deletes |
| password_reset_tokens | Reset token by email |
| sessions | Database-backed login sessions |
| user_settings | Currency, country, date format, timezone, weekly summary, two-step flag, opening balance, notifications seen |
| categories | User or system category with name, type, color, icon, and sort order |
| transactions | User, category, type, amount, currency, date, description, private flag, soft deletes |
| budgets | User, category, month, and amount |
| notifications | UUID, type, notifiable record, data, and read time |
| user_google_accounts | Google ID, email, access and refresh tokens, scopes |
| recurring_transactions | User, category, type, amount, frequency, next and last run dates, end date, active flag |
| savings_goals | User, name, target amount, saved amount, target date, completion state |
| savings_contributions | Goal, amount, date, and note |
| google_calendar_events | User, transaction, Google event ID, and sync time |
| cache and cache_locks | Database-backed cache |
| jobs, job_batches, failed_jobs | Database-backed queue |

# Interface Design

Screens are built with Blade templates and shared components for layout, icons, money values, month navigation, statistics, and the splash screen.

JavaScript in resources/js/app.js handles charts, dialogs, toasts, description counters, balance previews, password toggles, category filtering, confirmation forms, user menus, and the splash screen.

The dashboard uses Chart.js with data passed from the server as JSON in canvas data attributes. The Inter font is loaded through Bunny Fonts.

# Security

Guest routes cover login, registration, and password reset. All other routes require authentication. Five policies restrict records to their owner.

Google routes are limited to six requests per minute. Form requests validate input. Session storage uses the database driver. Passwords are hashed by Laravel.

# Tools and Technologies

| Area | Technology |
|---|---|
| Language and framework | PHP 8.4.1 or later, Laravel 13.17 |
| Templates | Blade |
| Scripts | Vanilla JavaScript ES modules |
| Styling | Tailwind CSS version 4 |
| Build | Vite version 8 with the Laravel Vite plugin |
| Charts | Chart.js version 4.6 |
| Database | MySQL on Laragon |
| Tests | PHPUnit 12.5, Mockery, Faker |
| Code style | Laravel Pint |

# Design Decisions and Reasons

Blade was used instead of a single-page framework because the screens are server-rendered and the project already uses Blade components.

MySQL was used because the local Laragon environment provides it and the settings file names moneymate as the database.

Database-backed sessions, cache, and queue were used so the application does not need another service in the local environment.

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate technical design | To be decided |
| 1.1 | 2026-11-22 | Documented the three scheduled Artisan commands and their timings | To be decided |
| 1.2 | 2026-11-29 | Updated the technology table to match the Composer PHP constraint | To be decided |
