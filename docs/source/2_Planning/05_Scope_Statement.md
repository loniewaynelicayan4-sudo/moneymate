---
title: Scope Statement
project: MoneyMate
author: To be decided
version: 1.2
date: 2026-11-29
status: Draft
---
# Project Summary and Justification

MoneyMate gives students one place to record income and expenses, set budgets, and track savings. The application replaces scattered notes and spreadsheets.

The project is justified because a single record gives faster totals and earlier warnings. The Business Case estimates a positive net present value of PHP 248,635.

# Product Characteristics and Requirements

1. The application runs on PHP 8.4.1 or later with Laravel 13.17 and MySQL on Laragon at http://moneymate.localhost.
2. Authentication supports registration, login, logout, password reset, and Google sign-in.
3. Transactions record type, amount, currency, date, category, and description, and can be filtered.
4. Categories support system records and user records with a name, type, color, and icon.
5. Budgets store one amount per user, category, and month.
6. The dashboard shows monthly charts and insights, with a large transaction amount of 5,000 and a low balance threshold of 1,000.
7. Reports support filters and transaction export.
8. Recurring transactions use a frequency, a next run date, and an optional end date.
9. Savings goals store a target amount, saved amount, target date, and contributions.
10. Notifications cover insights, large transactions, low balances, posted recurring items, and reached goals.
11. The weekly summary is sent by email when the user setting is enabled.
12. Each user can see only their own records.
13. The monthly savings target used by insights is 2,000.
14. Scheduled commands generate insights daily at 07:00, post due recurring transactions hourly, and queue weekly summaries every Monday at 08:00 in the Asia/Manila timezone.
15. Recurring transactions use daily, weekly, or monthly frequency.

# Summary of Deliverables

Project Management Deliverables:

- Business Case and Project Charter
- Project Selection and Statement of Work
- Stakeholder Register and Stakeholder Management Strategy
- Kickoff Meeting and Team Contract
- Project Management Plan and all planning documents
- Risk Register, Issue Log, and Change Control records
- Progress Reports, Milestone Reports, and Earned Value Reports
- Lessons Learned, Client Acceptance Form, and Final Project Report

Product Deliverables:

- Laravel application with Blade views and vanilla JavaScript modules
- Database migrations for all application tables
- Feature tests and unit tests
- Charts on the dashboard and in reports
- Weekly summary email and notification center
- Google sign-in and Google Calendar sync routes

# Out of Scope

- Hosting on a public server; the agreed environment is local Laragon: [To be decided]
- A mobile application
- A separate administrator role; no admin role was found in the project
- Payment processing or bank account links
- Purchases or outsourced work; none were found in the project
- Contract closeout; there is no outsourced contract to close

# Project Success Criteria

- Scope: all features listed above are present and working.
- Time: the plan finishes by 2026-12-31, pending the confirmed deadline: [To be decided].
- Cost: the work stays within the assumed budget of PHP 64,000, pending approval: [To be decided].
- Sponsor: the sponsor accepts the application after the feature tests pass.

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate scope statement | To be decided |
| 1.1 | 2026-11-22 | Added scheduled command scope, recurrence detail, and the one-line procurement and contract-closeout omission notes | To be decided |
| 1.2 | 2026-11-29 | Updated the PHP version in the product characteristics | To be decided |
