---
title: Requirements Traceability Matrix
project: MoneyMate
author: To be decided
version: 1.1
date: 2026-11-22
status: Draft
---
# Purpose

This matrix links each MoneyMate requirement to its source, work package, design item, and test case. It helps the team find missing work before handover.

# Matrix

| Requirement ID | Requirement | Source | WBS Item | Design Item | Test Case ID | Status |
|---|---|---|---|---|---|---|
| FR-01 | Registration, login, and password reset | routes/web.php | 3.1 | Auth views | TC-01 | Planned |
| FR-02 | Google sign-in and disconnect | GoogleAuthController | 3.1 | Settings view | TC-02 | Planned |
| FR-03 | Profile and password editing | ProfileController | 3.1 | Profile view | TC-03 | Planned |
| FR-04 | Settings editing | SettingsController | 3.1 | Settings view | TC-04 | Planned |
| FR-05 | Transaction management | TransactionController | 3.2 | Transaction views | TC-05 | Planned |
| FR-06 | Category management | CategoryController | 3.2 | Category views | TC-06 | Planned |
| FR-07 | Monthly budgets | BudgetController | 3.2 | Budget views | TC-07 | Planned |
| FR-08 | Dashboard charts and insights | DashboardController | 3.3 | Dashboard view | TC-08 | Planned |
| FR-09 | Reports and export | ReportController | 3.3 | Report view | TC-09 | Planned |
| FR-10 | Recurring transactions | RecurringTransactionController | 3.2 | Recurring views | TC-10 | Planned |
| FR-11 | Savings goals and contributions | SavingsGoalController | 3.2 | Savings goal views | TC-11 | Planned |
| FR-12 | Notification center | NotificationController | 3.2 | Notification view | TC-12 | Planned |
| FR-13 | Budget insight notices | BudgetInsight notifications | 3.4 | Dashboard and toasts | TC-13 | Planned |
| FR-14 | Large transaction and low balance warnings | TransactionAlertEvaluator | 3.4 | Notification view | TC-14 | Planned |
| FR-15 | Savings goal reached notice | SavingsGoalReached | 3.4 | Notification view | TC-15 | Planned |
| FR-16 | Recurring transaction posted notice | RecurringTransactionPosted | 3.4 | Notification view | TC-16 | Planned |
| FR-17 | Weekly summary email | WeeklySummary mail | 3.4 | Email template | TC-17 | Planned |
| FR-18 | Google Calendar sync | GoogleCalendarSyncController | 3.5 | Settings view | TC-18 | Planned |
| FR-19 | Budget limit warning | TransactionAlertEvaluator | 3.4 | Notification view | TC-24 | Planned |
| FR-20 | Scheduled commands | routes/console.php | 3.4 | Scheduler | TC-25 | Planned |
| NFR-01 | User data isolation | Policies | 3.6 | Authorization layer | TC-19 | Planned |
| NFR-02 | PHP and Laravel versions | composer.json | 2.3 | Project configuration | TC-20 | Planned |
| NFR-03 | Local MySQL environment | .env.example | 2.3 | Database migrations | TC-20 | Planned |
| NFR-04 | Route throttling | routes/web.php | 3.6 | Route definitions | TC-21 | Planned |
| NFR-05 | Form request validation | app/Http/Requests | 3.6 | Request classes | TC-22 | Planned |
| NFR-06 | Feature test coverage | tests/Feature | 4.2 | Test suite | TC-23 | Planned |

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate traceability matrix | To be decided |
| 1.1 | 2026-11-22 | Traced the budget-limit warning and scheduled command requirements to test cases | To be decided |
