---
title: "Business Requirements Document"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-05"
version: "1.0"
status: "Final"
---

## 1. Purpose

This document states what MoneyMate must do for student users and what the team must prove before the application is accepted. Each requirement has an ID so it can be traced to design, build and test work.

## 2. Business Need

Students record money in notes and spreadsheets. The record is incomplete, totals are rebuilt by hand, and overspending is noticed late. MoneyMate gives each student one private record that produces totals, charts, budgets, alerts and reports automatically.

## 3. Users and Roles

| User | What they need |
|---|---|
| Student user | Record income and expenses, set budgets and goals, review reports and receive alerts |
| Returning user | Sign in, reset a password, change settings and export data |
| Administrator / maintainer | Keep the local environment, scheduled jobs and database running |
| Project sponsor | See evidence that the agreed scope is complete and the investment is justified |

## 4. Scope

### In scope

- Registration, login, logout and password reset.
- Google sign-in and Google Calendar sync when credentials are available.
- Profile and settings.
- Income and expense transactions, categories, search, filters, edit and delete.
- Monthly budgets per category.
- Savings goals and contributions.
- Recurring transactions and scheduled posting.
- Dashboard, charts, reports and CSV export.
- Notification centre and threshold alerts.
- Weekly summary email.
- User data isolation and input validation.
- Automated tests and user acceptance testing.

### Out of scope

- Native mobile applications.
- Public hosting and production support.
- Bank feeds and automatic statement import.
- Shared household accounts.
- Hardware and paid third-party services.

## 5. Functional Requirements

| ID | Requirement | Priority | Acceptance criteria |
|---|---|---|---|
| FR-01 | A user can create an account, log in, log out and reset a password. | High | Valid credentials start a session; invalid credentials are rejected; a reset link sets a new password and cannot be reused |
| FR-02 | A user can sign in with Google and disconnect Google access. | Medium | The Google account is linked to the signed-in user only; disconnect removes the link |
| FR-03 | A user can view and edit a profile, change a password and delete an account. | Medium | Valid changes save to the correct user; deleting an account requires the password and removes access |
| FR-04 | A user can set currency, country, date format, timezone, weekly summary preference and opening balance. | Medium | Saved settings appear after reload and are used by reports and schedules |
| FR-05 | A user can create, edit, delete and filter income and expense transactions. | High | Each saved entry appears in history, affects the balance and can be edited or deleted by its owner only |
| FR-06 | A user can create, edit and delete personal categories while shared default categories remain available. | High | Custom categories appear in the transaction form and reports; another user cannot see them |
| FR-07 | A user can set a monthly budget for a category. | High | The budget saves for the selected category and month and displays limit, spent and remaining |
| FR-08 | A user can view a dashboard with monthly totals and charts. | High | Income, expenses, balance and charts match the saved transactions for the selected month |
| FR-09 | A user can view reports and export transactions to CSV. | High | Report totals match the transaction list; the exported file contains date, type, category, description, amount and currency |
| FR-10 | A user can create, edit and delete recurring transactions. | High | A rule saves the amount, category and schedule; due rules create real transactions |
| FR-11 | A user can create, edit and delete savings goals and add contributions. | High | Contributions increase progress; reaching the target completes the goal and raises a notice |
| FR-12 | A user can view notifications and mark one or all as read. | Medium | Read state changes for the signed-in user only |
| FR-13 | The system generates budget insights and shows a notice when a new insight arrives. | Medium | An insight is created on schedule and displayed once as a toast |
| FR-14 | The system warns about large transactions and low balances. | Medium | A transaction above the large-transaction threshold raises one alert; a balance below the low-balance threshold raises one alert |
| FR-15 | The system confirms when a savings goal is reached. | Medium | A goal-reached notice is created when contributions meet the target |
| FR-16 | The system confirms when a recurring transaction is posted. | Medium | A posted-recurring notice is created with the transaction reference |
| FR-17 | The system sends a weekly summary email when the user enables it. | Medium | The email lists the week's income, expenses and balance and is sent only to opted-in users |
| FR-18 | A user can sync transactions to Google Calendar. | Low | A synced transaction stores one calendar event record; disconnect removes access |
| FR-19 | The system warns when spending passes a category budget. | Medium | An over-limit budget raises one notice and the budget screen shows the overage |
| FR-20 | Scheduled commands generate insights daily, post due recurring entries hourly and queue weekly summaries every Monday. | High | The scheduler runs without overlapping jobs and the commands create the expected records |

## 6. Non-Functional Requirements

| ID | Requirement | Measure |
|---|---|---|
| NFR-01 | User data is isolated | A user cannot read or change another user's records; policy tests pass |
| NFR-02 | Supported runtime | PHP 8.4.1 or later and Laravel 13.17 |
| NFR-03 | Database | MySQL through the local Laragon environment |
| NFR-04 | Abuse protection | Google routes are limited to six requests per minute |
| NFR-05 | Input validation | Form requests reject missing, malformed and out-of-range input before saving |
| NFR-06 | Test coverage | Every high-priority requirement has at least one automated or documented acceptance test |
| NFR-07 | Usability | A first-time student can record a transaction and find it on the dashboard without help |
| NFR-08 | Performance | Main pages load in under three seconds on the local environment |
| NFR-09 | Maintainability | Code follows Laravel conventions and passes Pint |
| NFR-10 | Portability | A fresh clone can be installed with the documented setup steps |

## 7. Business Rules

1. Income increases the balance; expenses reduce it.
2. A transaction belongs to exactly one user and one category.
3. A budget belongs to one user, one category and one month.
4. A savings goal is complete when contributions reach the target amount.
5. A recurring rule posts only when the next run date is due and the rule is active.
6. A large transaction is PHP 5,000 or more.
7. A low balance is below PHP 1,000.
8. The default monthly savings target is PHP 2,000.
9. Alerts are created once per event and can be marked read.
10. A user cannot see or change another user's record, even by changing an ID in the URL.

## 8. Assumptions and Dependencies

- Google OAuth credentials and mail settings are supplied for live integration testing.
- The local Laragon environment, PHP 8.5 runtime and MySQL service remain available.
- The sponsor approves the requirements baseline on 2026-12-01.
- Student test participants are available before user acceptance testing.

## 9. Acceptance

The requirements baseline is accepted when the sponsor approves this document, the traceability matrix links every high-priority requirement to a test, and no high-priority requirement is missing from the build.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Requirements baselined with functional, non-functional and business rules | Lonie Wayne Licayan |
