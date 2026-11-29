---
title: Requirements Document
project: MoneyMate
author: To be decided
version: 1.2
date: 2026-11-29
status: Draft
---
# Purpose

This document lists what MoneyMate must do. Each item has an ID so it can be traced to the work breakdown and to a test case.

# How Requirements Are Collected, Approved, and Changed

Requirements were collected from the routes, controllers, models, views, and tests in the MoneyMate project folder. The sponsor must approve the list: [To be decided].

A change to a requirement is recorded in a change request. The project manager decides who reviews it. Approved changes update this document and the Traceability Matrix.

# Requirements

| ID | Requirement | Type | Priority | Source | Status |
|---|---|---|---|---|---|
| FR-01 | A user can register, log in, log out, and reset a password. | Functional | High | routes/web.php | Planned |
| FR-02 | A user can sign in with Google and disconnect Google access. | Functional | Medium | GoogleAuthController | Planned |
| FR-03 | A user can view and edit a profile, change a password, and delete an account. | Functional | Medium | ProfileController | Planned |
| FR-04 | A user can change currency, country, date format, timezone, weekly summary, and opening balance. | Functional | Medium | SettingsController | Planned |
| FR-05 | A user can create, edit, delete, and filter income and expense transactions. | Functional | High | TransactionController | Planned |
| FR-06 | A user can create, edit, and delete categories, including system categories. | Functional | High | CategoryController | Planned |
| FR-07 | A user can set a monthly budget for a category. | Functional | High | BudgetController | Planned |
| FR-08 | A user can view a dashboard with monthly charts and insights. | Functional | High | DashboardController | Planned |
| FR-09 | A user can view reports and export transactions. | Functional | High | ReportController | Planned |
| FR-10 | A user can create, edit, and delete recurring transactions. | Functional | High | RecurringTransactionController | Planned |
| FR-11 | A user can create, edit, delete, and contribute to savings goals. | Functional | High | SavingsGoalController | Planned |
| FR-12 | A user can view notifications and mark one or all as read. | Functional | Medium | NotificationController | Planned |
| FR-13 | The system raises insights for budgets and sends a notice when a new insight is available. | Functional | Medium | BudgetInsight notifications | Planned |
| FR-14 | The system warns about large transactions and low balances. | Functional | Medium | TransactionAlertEvaluator | Planned |
| FR-15 | The system confirms when a savings goal is reached. | Functional | Medium | SavingsGoalReached | Planned |
| FR-16 | The system confirms when a recurring transaction is posted. | Functional | Medium | RecurringTransactionPosted | Planned |
| FR-17 | The system sends a weekly summary email when the setting is enabled. | Functional | Medium | WeeklySummary mail | Planned |
| FR-18 | A user can sync transactions to Google Calendar. | Functional | Low | GoogleCalendarSyncController | Planned |
| FR-19 | The system warns when spending passes a category budget. | Functional | Medium | TransactionAlertEvaluator | Planned |
| FR-20 | Scheduled commands generate insights daily, post due recurring transactions hourly, and queue weekly summaries every Monday. | Functional | High | routes/console.php | Planned |
| NFR-01 | Each user can see and change only their own records. | Non-functional | High | Policies on five models | Planned |
| NFR-02 | The application runs on PHP 8.4.1 or later with Laravel 13.17. | Non-functional | High | composer.json | Planned |
| NFR-03 | The application uses MySQL through the local Laragon environment. | Non-functional | High | .env.example | Planned |
| NFR-04 | Google sign-in and sync routes are limited to six requests per minute. | Non-functional | Medium | routes/web.php | Planned |
| NFR-05 | Input is validated through form requests before it is saved. | Non-functional | High | app/Http/Requests | Planned |
| NFR-06 | The main features are covered by feature tests. | Non-functional | High | tests/Feature | Planned |

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate requirements | To be decided |
| 1.1 | 2026-11-22 | Added account deletion, budget-limit warning, and scheduled command requirements from verified code | To be decided |
| 1.2 | 2026-11-29 | Aligned the PHP requirement with the installed dependency constraint | To be decided |
