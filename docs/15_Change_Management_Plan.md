---
title: "Change Management Plan"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-15"
version: "1.0"
status: "Final"
---

## 1. Purpose

This plan covers the people side of MoneyMate: how students move from scattered notes and spreadsheets to one shared application, and how the team manages that transition. It is separate from project change control, which handles changes to scope, schedule, cost, or quality through MM-21.

In short: MM-15 manages adoption; MM-21 manages baseline changes.

## 2. Current and Future State

### 2.1 Current state

Students record income and expenses in notebooks, phone notes, or spreadsheets. Each method is separate, totals are rebuilt by hand, categories are inconsistent, and overspending is noticed late. There is no reliable monthly view and no alert when a budget is crossed.

### 2.2 Future state

Each student has one private MoneyMate account. Every income and expense is recorded once, the balance updates automatically, categories are consistent, budgets and savings goals are visible, and alerts and reports show where the money goes.

### 2.3 Gap

The gap is not only technical. Students must trust the application, learn where to record a transaction, and change the habit of using a separate spreadsheet. Adoption depends on a simple first-use experience and a short demonstration.

## 3. Change Impact

| Area | Impact | Who is affected |
|---|---|---|
| Daily habit | Record every transaction in MoneyMate instead of a notebook | Student users |
| Accuracy | Totals and reports replace manual calculation | Student users |
| Visibility | Budgets and alerts make overspending visible earlier | Student users |
| Support | A maintainer must keep the local environment and scheduled jobs running | Future maintainer |
| Process | Defects and tests are tracked on the board | Project team |
| Documentation | A complete Word document set must be maintained | Project team |

## 4. Stakeholders

| Group | Role in the change | Interest | Influence |
|---|---|---|---|
| Student users | Adopt the application | High | Low |
| Student User Representative (Joie Velasco) | Voice of the user in reviews | High | Low |
| Project Sponsor (Course Instructor / Faculty Adviser) | Approves adoption and acceptance | High | High |
| Project Manager (Lonie Wayne Licayan) | Plans and drives the transition | High | High |
| Backend Developer (Shem Casul) | Builds the reliable record | High | High |
| UI/UX Designer (Thomas Bandoy) | Makes the first use simple | High | High |
| QA / Tester (John Kieth Fetiluna) | Proves the change works | High | Medium |
| Future maintainer | Keeps the service running | Medium | Low |

## 5. Strategy and Objectives

1. Make the first transaction easy: a new user records income or an expense within two minutes without help.
2. Make the value visible: the dashboard shows the month's income, expenses, and balance immediately after the first entry.
3. Build trust: totals match the transaction list and a user cannot see another user's data.
4. Reduce effort: categories, recurring entries, and reports remove repeated manual work.
5. Support the transition: a short guide and a live demonstration at handover.

## 6. Change Activities by Phase

### 6.1 Preparation (2026-11-22 to 2026-12-07)

- Confirm the user need with the student representative.
- Agree the screen inventory and the first-use path.
- Write the onboarding steps and the acceptance criteria.
- Baseline the requirements in MM-05.

### 6.2 Implementation (2026-12-02 to 2026-12-28)

- Build and test the main flows.
- Run design reviews with the student representative.
- Fix usability defects found during testing.
- Demonstrate the working application at each milestone.

### 6.3 Sustainment (2026-12-28 to 2026-12-31)

- Hand over the application, database, documents, and support notes.
- Train the maintainer on setup, backup, scheduler, and mail settings.
- Obtain formal acceptance from the sponsor.
- Record lessons in MM-28.

## 7. Communication

The communication approach is defined in MM-14. Key messages:

- MoneyMate gives you one private record of your money.
- Your totals and reports are calculated for you.
- Your data is yours; no other user can see it.
- Report a confusing screen and it will be reviewed.

## 8. Training and Support

| Audience | Need | Method |
|---|---|---|
| Student users | Record a transaction, set a budget, read the dashboard | Short guide and live demonstration |
| Student representative | Run acceptance scenarios | Guided walkthrough before UAT |
| Future maintainer | Start the app, run migrations, run scheduler and queue, back up the database | Handover session and written steps |
| Project team | Use the board and document build | Onboarding in MM-11 |

## 9. Resistance and Risk

| Concern | Response |
|---|---|
| "I already have a spreadsheet" | Show that import-free recording is faster and totals are automatic |
| "I do not trust the balance" | Compare the balance with the transaction list in front of the user |
| "The screen is confusing" | Log the issue, review it with the designer, and fix the click target or label |
| "I will forget to record" | Use recurring entries and the weekly summary to prompt the habit |

Change-related risks are recorded in MM-13.

## 10. Measures of Success

| Measure | Target |
|---|---|
| Task completion | A first-time user records a transaction without help |
| Accuracy | Dashboard, report, and CSV totals match the transaction list |
| Privacy | No cross-user access in testing |
| Adoption | Student representative completes the acceptance scenarios |
| Defects | No high-priority UI defect open at handover |
| Support | Maintainer can start and back up the application from the written steps |

## 11. Budget and Resources

The change activities use existing team time and the approved project budget of PHP 64,000. No paid training, licence, or external consultant is included. The main cost is the team's hours for design review, testing, documentation, and the handover session.

## 12. Timeline

| Milestone | Date | Change outcome |
|---|---|---|
| Requirements approved | 2026-12-01 | User need and acceptance criteria agreed |
| Design complete | 2026-12-07 | Screen inventory and first-use path agreed |
| Core features complete | 2026-12-18 | A user can record and review transactions |
| All features complete | 2026-12-28 | Budgets, goals, alerts, and reports available |
| Testing complete | 2026-12-30 | Usability defects fixed and retested |
| Handover | 2026-12-31 | Maintainer trained and sponsor accepts |

## 13. Governance

The Project Manager owns this plan. The sponsor approves adoption at each milestone. Baseline changes follow MM-21. The team reviews adoption evidence at the weekly meeting and records decisions in the board.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Change management plan completed with adoption strategy, activities, and measures | Lonie Wayne Licayan |
