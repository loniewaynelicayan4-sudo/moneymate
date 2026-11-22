---
title: Test Plan
project: MoneyMate
author: To be decided
version: 1.1
date: 2026-11-22
status: Draft
---
# Purpose

This plan defines how MoneyMate is tested. It links each test case to a feature and a requirement ID.

# Scope of Testing

Testing covers authentication, Google sign-in, registration, profile, settings, transactions, categories, budgets, dashboard, insights, notifications, recurring transactions, reports, savings goals, weekly summary, and Google Calendar sync.

Testing does not cover public hosting or a mobile client. Those items are out of scope.

# Test Environment

The test environment is the local Laragon installation on Windows. The application uses PHP 8.5, Laravel 13.17, MySQL, and PHPUnit 12.5 with Mockery and Faker.

Feature tests use the project's test database configuration. Google services are mocked where a test needs them.

# Responsibilities

| Role | Responsibility |
|---|---|
| Tester/QA | Maintain test cases, run the suite, and report defects. |
| Backend Developer | Fix defects in controllers, models, policies, and services. |
| Frontend Developer | Fix defects in views, charts, and JavaScript interactions. |
| Project Manager | Confirm test coverage and accept the Test Report. |

All named people are [To be decided].

# Test Cases

| ID | Feature | Steps | Expected Result | Requirement ID |
|---|---|---|---|---|
| TC-01 | Authentication and registration | Register, log in, log out, and request a password reset | Each flow succeeds and the session state changes correctly | FR-01 |
| TC-02 | Google sign-in | Follow the redirect and callback with a mocked Google response | The user is linked or logged in; disconnect removes the link | FR-02 |
| TC-03 | Profile | Edit profile fields and change the password | Valid changes are saved and invalid input is rejected | FR-03 |
| TC-04 | Settings | Change currency, timezone, date format, and opening balance | The saved settings appear on the settings screen | FR-04 |
| TC-05 | Transactions | Create, edit, filter, and delete a transaction | The list and totals match the saved records | FR-05 |
| TC-06 | Categories | Create, edit, and delete a category | Only the owner's categories are shown and system categories remain | FR-06 |
| TC-07 | Budgets | Create and update a monthly budget | The budget appears for the chosen category and month | FR-07 |
| TC-08 | Dashboard | Open the dashboard for a selected month | Charts and insight cards show values from that month | FR-08 |
| TC-09 | Reports and export | Filter a report and export transactions | The report matches the filter and the export downloads | FR-09 |
| TC-10 | Recurring transactions | Create, edit, and delete a recurring entry | The next run date and active state are saved | FR-10 |
| TC-11 | Savings goals | Create a goal and add a contribution | Saved amount and completion state are correct | FR-11 |
| TC-12 | Notifications | Open the center and mark one or all as read | Read state updates for the signed-in user only | FR-12 |
| TC-13 | Budget insights | Reach an insight condition and open the dashboard | An insight notice is available and shown | FR-13 |
| TC-14 | Warnings | Record a large transaction and a low balance | The matching notice is created | FR-14 |
| TC-15 | Goal reached | Add a contribution that meets the target | The goal is complete and a notice is created | FR-15 |
| TC-16 | Recurring posted | Post a due recurring transaction | A transaction is created and a notice is raised | FR-16 |
| TC-17 | Weekly summary | Enable the setting and generate the summary | The email contains the expected totals | FR-17 |
| TC-18 | Calendar sync | Sync a transaction with a mocked Google service | An event record is stored once | FR-18 |
| TC-19 | Data isolation | Try to open another user's record | Access is denied | NFR-01 |
| TC-20 | Environment | Check the framework version and database connection | The application boots against local MySQL | NFR-02, NFR-03 |
| TC-21 | Throttling | Send more than six Google requests in one minute | Extra requests are rejected | NFR-04 |
| TC-22 | Validation | Submit invalid form data | The form returns errors and saves nothing | NFR-05 |
| TC-23 | Test suite | Run the full PHPUnit suite | All tests pass | NFR-06 |
| TC-24 | Budget limit warning | Record an expense that passes the category budget | A budget limit notice is created once | FR-19 |
| TC-25 | Scheduled commands | Run the three Artisan commands with test data | Insights, posted entries, and weekly summaries are created | FR-20 |

# Defect Reporting

Each failed test is recorded in the Issue Log with an ID, date, owner, priority, and status. The developer adds a regression test with the fix.

A high-priority defect blocks handover. The tester reruns the failed test before the issue is closed.

# Pass and Fail Criteria

The release passes when all test cases pass, no high-priority defect is open, and user data isolation is confirmed. The release fails if any high-priority defect remains at task T9.

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate test plan | To be decided |
| 1.1 | 2026-11-22 | Added test cases for budget-limit warnings and scheduled commands | To be decided |
