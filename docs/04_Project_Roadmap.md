---
title: "Project Roadmap"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-04"
version: "1.0"
status: "Final"
---

## Purpose

The roadmap shows how MoneyMate moves from an approved idea to a tested, accepted application. It groups the work into five phases and connects each phase to a milestone, a deliverable and a decision.

## Roadmap at a Glance

| Phase | Dates | Main outcome | Exit decision |
|---|---|---|---|
| Initiating | 2026-11-22 to 2026-11-27 | Problem, business case, charter and stakeholders agreed | Sponsor authorises the project |
| Planning | 2026-11-25 to 2026-12-07 | Requirements, design, schedule, budget and support plans baselined | Sponsor and team approve the plan |
| Executing | 2026-12-02 to 2026-12-28 | MVP features built and integrated | Build is ready for formal testing |
| Monitoring and controlling | 2026-11-22 to 2026-12-30 | Progress, risks, changes, quality and performance tracked | No high-priority defect or unapproved change remains |
| Closing | 2026-12-28 to 2026-12-31 | UAT, handover, lessons learned and closure | Sponsor accepts the application and closes the project |

## Timeline

```text
Nov 22        Nov 27     Dec 01        Dec 07     Dec 18     Dec 28     Dec 31
  |-------------|-----------|-------------|-----------|----------|----------|
  Initiating    Charter     Requirements  Design      Core       All        Handover
                            approved      complete    features   features   and closure
```

## Release Plan

| Release | Scope | Target date | Owner |
|---|---|---|---|
| R0 — Foundation | Project set-up, authentication, profile, settings, database | 2026-12-11 | Shem Casul / Thomas Bandoy |
| R1 — Core money records | Transactions, categories, balance, history, transaction form | 2026-12-18 | Shem Casul |
| R2 — Planning and insight | Budgets, savings goals, recurring entries, dashboard, reports and export | 2026-12-22 | Shem Casul / Thomas Bandoy |
| R3 — Alerts and integrations | Notifications, insights, weekly summary, Google sign-in and Calendar sync | 2026-12-28 | Shem Casul |
| R4 — Acceptance | UAT, defect fixes, handover and closure | 2026-12-31 | Lonie Wayne Licayan |

## Milestones

| ID | Milestone | Date | Evidence | Owner |
|---|---|---|---|---|
| M1 | Requirements approved | 2026-12-01 | Signed requirements baseline and RTM | Lonie Wayne Licayan |
| M2 | Design complete | 2026-12-07 | Technical design, screen inventory and data model | Shem Casul / Thomas Bandoy |
| M3 | Core features complete | 2026-12-18 | Working transaction, category, balance and history flows | Shem Casul |
| M4 | All features complete | 2026-12-28 | Feature-complete build and integration notes | Shem Casul |
| M5 | Testing complete | 2026-12-30 | Test report, defect log and retest evidence | John Kieth Fetiluna |
| M6 | Handover and closure | 2026-12-31 | Acceptance form, handover pack and closure report | Lonie Wayne Licayan |

## Phase Detail

### Initiating

- Confirm the problem, users and measurable benefit.
- Compare build, spreadsheet and do-nothing options.
- Record the approved budget of PHP 64,000 over three years.
- Name the team and the project sponsor.
- Approve the charter and start planning.

### Planning

- Convert the feature list into numbered requirements and acceptance criteria.
- Design the database, screens, routes, validation and security model.
- Build the WBS, schedule, cost baseline and resource plan.
- Agree risk, communication, change and test approaches.
- Obtain approval of the plan before committing to the build.

### Executing

- Build authentication, profile and settings.
- Build transactions, categories, balance, history, budgets, goals and recurring entries.
- Build the dashboard, reports, charts and CSV export.
- Build notifications, insights, weekly summary and Google integration.
- Keep the board current and report progress every week.

### Monitoring and controlling

- Compare completed work with the schedule and budget.
- Track risks, assumptions, issues and dependencies in the RAID log.
- Control changes through the Change Request Form.
- Test each feature and record defects with evidence.
- Block handover while a high-priority defect remains open.

### Closing

- Run user acceptance tests with the student representative.
- Fix accepted defects and retest them.
- Hand over the application, database, documents and support notes.
- Record lessons learned and obtain formal acceptance.
- Close the project and archive the evidence.

## Dependencies

| Dependency | Needed by | Impact if late | Owner |
|---|---|---|---|
| Confirmed team and roles | 2026-11-27 | Planning and task ownership stall | Lonie Wayne Licayan |
| Approved requirements | 2026-12-01 | Design and build cannot be baselined | Lonie Wayne Licayan |
| Google OAuth credentials | 2026-12-21 | Google sign-in and Calendar sync cannot be tested live | Shem Casul |
| Working Laragon, PHP 8.5 and MySQL | Every phase | Application cannot run or be tested | Shem Casul |
| Test data and student participants | 2026-12-23 | UAT cannot prove usability | John Kieth Fetiluna |

## Roadmap Governance

The roadmap is reviewed at every weekly meeting. A date change of more than three days, a new feature, or a budget change requires a change request. The Project Manager updates this roadmap and the schedule after approval.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Roadmap completed with phases, releases, milestones and dependencies | Lonie Wayne Licayan |
