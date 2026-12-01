---
title: "Project Charter"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-02"
version: "1.0"
status: "Final"
---

## Document Control

| Field | Value |
|---|---|
| Document Owner | Lonie Wayne Licayan, Project Manager |
| Prepared By | MoneyMate Project Team |
| Approved By | Course Instructor / Faculty Adviser (Project Sponsor) |
| Approval Date | 2026-12-01 |
| Baseline | Scope, schedule and budget in this charter |

## 1. Purpose

MoneyMate is a web application that gives college students one place to record income and expenses, set budgets and savings goals, and see where their money goes. It replaces scattered notes and spreadsheets with a single record that produces totals, charts, warnings and reports automatically.

The charter authorises the team to complete the MoneyMate MVP and its project documentation by 2026-12-31.

## 2. Project Objectives

1. Deliver a working Laravel application at `http://moneymate.localhost` by 2026-12-31.
2. Let a student record income and expenses, edit or delete a transaction, and see the balance update correctly.
3. Provide monthly budgets, savings goals, recurring transactions, categories, reports and CSV export.
4. Raise in-app alerts for large transactions, low balances, exceeded budgets, reached goals and posted recurring entries.
5. Send a weekly summary email and support optional Google sign-in and Google Calendar sync.
6. Protect every record so a signed-in user can read and change only their own data.
7. Submit a complete 29-document project set in Word format.

## 3. Scope

### In scope

- Registration, login, logout and password reset.
- Google sign-in and Google Calendar sync when credentials are available.
- Profile and settings, including currency, timezone, date format, opening balance and notification preferences.
- Income and expense transactions with categories, search, filters, edit and delete.
- Monthly budgets per category, savings goals and contributions.
- Recurring transactions and the scheduled posting command.
- Dashboard, spending charts, reports and CSV export.
- Notification centre, budget insights and threshold alerts.
- Weekly summary email.
- Automated feature tests and user acceptance testing.
- The full project document set (MM-00 to MM-29).

### Out of scope

- A native mobile application.
- Public cloud hosting and production support.
- Bank feeds or automatic import from financial institutions.
- Multi-user shared household accounts.
- Hardware purchases.

## 4. Success Criteria

| Criterion | Measure |
|---|---|
| Features work | All MVP acceptance tests pass and no high-priority defect is open at handover |
| Data is private | A user cannot open or change another user's record |
| Balance is correct | Income minus expenses matches the transaction list for every tested month |
| Budgets work | An over-limit budget produces one alert and appears in reports |
| Reports are correct | Chart and report totals match the transaction list and exported CSV |
| A student can use it | A first-time user records a transaction and finds it on the dashboard without help |
| Documents are complete | MM-00 to MM-29 are present and render as Word files with no placeholder text |
| Schedule is met | Handover occurs on or before 2026-12-31 |

## 5. Major Deliverables

1. MoneyMate Laravel application and MySQL schema.
2. Automated test suite and test evidence.
3. Deployed local build at `http://moneymate.localhost`.
4. User acceptance sign-off.
5. Technical design, test plan, status reports and closure documents.
6. Complete Word document set.

## 6. Milestones

| Milestone | Date | Owner | Status at 2026-12-01 |
|---|---|---|---|
| Requirements approved | 2026-12-01 | Lonie Wayne Licayan | Complete |
| Design complete | 2026-12-07 | Shem Casul / Thomas Bandoy | In progress |
| Core features complete | 2026-12-18 | Shem Casul | On track; MVP features already built |
| All features complete | 2026-12-28 | Shem Casul / Thomas Bandoy | Planned |
| Testing complete | 2026-12-30 | John Kieth Fetiluna | In progress |
| Handover and closure | 2026-12-31 | Lonie Wayne Licayan | Planned |

## 7. Budget

The approved planning budget is **PHP 64,000** over three years:

- Development: PHP 40,000.
- Operation and support: PHP 8,000 per year for Years 1 to 3.

The detailed cost baseline is in MM-09 Budget. Any purchase outside this amount requires an approved change request.

## 8. Team and Responsibilities

| Name | Role | Main responsibility |
|---|---|---|
| Course Instructor / Faculty Adviser | Project Sponsor | Approves scope, budget and handover |
| Lonie Wayne Licayan | Project Manager | Plan, track, control changes, report status and close the project |
| Shem Casul | Backend Developer | Routes, controllers, models, migrations, policies, services and integrations |
| Thomas Bandoy | UI/UX Designer and Frontend Developer | Screens, navigation, visual design, Blade views, charts and interaction details |
| John Kieth Fetiluna | QA / Tester | Test cases, functional and validation testing, defect reports and retesting |
| Radieh josh Rolida | Team Member / Documentation Support | Document review, board administration and evidence checking |
| Joie Velasco | Student User Representative | Represents student needs and participates in acceptance testing |

## 9. Assumptions and Constraints

### Assumptions

1. The team is available from 2026-11-22 to 2026-12-31.
2. The local Laragon, PHP 8.5 and MySQL environment remains available.
3. Google OAuth credentials and mail settings can be supplied for integration testing.
4. The sponsor accepts the PHP 64,000 planning budget.
5. Students have a browser and can access the local application during the demo.

### Constraints

1. The confirmed finish date is 2026-12-31.
2. The project must use PHP 8.4.1 or later and Laravel 13.17.
3. The application runs locally at `http://moneymate.localhost`.
4. No paid hosting, domain or third-party service is included.
5. All project documents must be delivered as Word files.

## 10. Initial Risks

| Risk | Response | Owner |
|---|---|---|
| Google credentials are unavailable | Test with mocks and record the limitation | Shem Casul |
| Reports show incorrect totals | Compare report totals with the transaction list and add tests | John Kieth Fetiluna |
| A user sees another user's record | Keep policy tests in the suite and review every new query | Shem Casul |
| Scheduled jobs do not run | Run the scheduler and queue worker during testing | Shem Casul |
| UI defects remain open at handover | Triage the Document bugs card and retest every fix | John Kieth Fetiluna / Thomas Bandoy |

The full register is in MM-13.

## 11. Authority and Approval

The Project Manager may make day-to-day decisions within the approved scope, schedule and budget. Changes to scope, milestones, budget or acceptance criteria require sponsor approval through MM-21 Change Request Form.

## 12. Sign-off

| Name | Role | Signature | Date |
|---|---|---|---|
| Course Instructor / Faculty Adviser | Project Sponsor | | 2026-12-01 |
| Lonie Wayne Licayan | Project Manager | | 2026-12-01 |
| Shem Casul | Backend Developer | | 2026-12-01 |
| Thomas Bandoy | UI/UX Designer | | 2026-12-01 |
| John Kieth Fetiluna | QA / Tester | | 2026-12-01 |

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Charter completed with confirmed team, budget, scope and milestones | Lonie Wayne Licayan |
