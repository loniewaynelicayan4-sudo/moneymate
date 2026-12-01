---
title: "Work Breakdown Structure"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-07"
version: "1.0"
status: "Final"
---

## Purpose

The Work Breakdown Structure divides MoneyMate into manageable work packages. Each package has an owner, a deliverable and a due date. The structure is the basis for the schedule and the cost estimate.

## WBS Hierarchy

- **1.0 MoneyMate**
  - **1.1 Initiating**
    - 1.1.1 Business case and options
    - 1.1.2 Charter, sponsor and team
    - 1.1.3 Stakeholder register
    - 1.1.4 Roadmap and kickoff
  - **1.2 Planning**
    - 1.2.1 Requirements and acceptance criteria
    - 1.2.2 Technical design and data model
    - 1.2.3 WBS, schedule and budget
    - 1.2.4 Resource, team and communication plans
    - 1.2.5 Risk, change and test plans
    - 1.2.6 Traceability matrix
  - **1.3 Executing**
    - 1.3.1 Authentication, profile and settings
    - 1.3.2 Transactions, categories, balance and history
    - 1.3.3 Dashboard, reports, charts and export
    - 1.3.4 Budgets, savings goals and recurring transactions
    - 1.3.5 Notifications, insights and weekly summary
    - 1.3.6 Google sign-in and Calendar sync
    - 1.3.7 Validation, authorisation and regression tests
  - **1.4 Monitoring and Controlling**
    - 1.4.1 Weekly status and progress reports
    - 1.4.2 Risk, issue and change control
    - 1.4.3 Functional and validation testing
    - 1.4.4 Earned value and performance review
  - **1.5 Closing**
    - 1.5.1 User acceptance testing
    - 1.5.2 Handover and support pack
    - 1.5.3 Lessons learned
    - 1.5.4 Project closure and sign-off

## WBS Dictionary

| WBS | Work package | Description | Deliverable | Owner | Due |
|---|---|---|---|---|---|
| 1.1.1 | Business case | Compare build, spreadsheet and do-nothing options and state the financial case | MM-01 Business Case | Lonie Wayne Licayan | 2026-11-24 |
| 1.1.2 | Charter and team | Confirm objectives, budget, roles, sponsor and authority | MM-02 Project Charter | Lonie Wayne Licayan | 2026-11-27 |
| 1.1.3 | Stakeholders | Identify stakeholders and engagement approach | MM-03 Stakeholder Register | Lonie Wayne Licayan | 2026-11-27 |
| 1.1.4 | Roadmap and kickoff | Set phases, releases and milestone dates | MM-04 Project Roadmap | Lonie Wayne Licayan | 2026-11-30 |
| 1.2.1 | Requirements | Convert features into numbered, testable requirements | MM-05 BRD | Lonie Wayne Licayan / John Kieth Fetiluna | 2026-12-01 |
| 1.2.2 | Design | Define architecture, data model, screens, validation and security | MM-16 Technical Design | Shem Casul / Thomas Bandoy | 2026-12-07 |
| 1.2.3 | Plans and baselines | Build WBS, schedule and cost baseline | MM-07, MM-08, MM-09 | Lonie Wayne Licayan | 2026-12-04 |
| 1.2.4 | Resource and team | Agree roles, capacity, working rules and communication | MM-10, MM-11, MM-14 | Lonie Wayne Licayan | 2026-12-04 |
| 1.2.5 | Risk, change and test | Agree risk, change and test methods | MM-12, MM-15, MM-17 | Lonie Wayne Licayan / John Kieth Fetiluna | 2026-12-07 |
| 1.2.6 | Traceability | Link requirements to design, build and tests | MM-23 RTM | John Kieth Fetiluna | 2026-12-07 |
| 1.3.1 | User foundation | Build registration, login, reset, profile, settings and Google sign-in | Working user screens | Shem Casul / Thomas Bandoy | 2026-12-11 |
| 1.3.2 | Money records | Build transactions, categories, balance, history, form and validation | Working transaction module | Shem Casul / Thomas Bandoy | 2026-12-18 |
| 1.3.3 | Insight and export | Build dashboard, charts, reports and CSV export | Dashboard and reports | Shem Casul / Thomas Bandoy | 2026-12-22 |
| 1.3.4 | Planning features | Build budgets, savings goals, contributions and recurring entries | Budget and savings modules | Shem Casul | 2026-12-24 |
| 1.3.5 | Alerts and email | Build notification centre, insights, threshold alerts and weekly summary | Notification flows | Shem Casul | 2026-12-26 |
| 1.3.6 | Google integration | Build Calendar sync, disconnect and event tracking | Google integration | Shem Casul | 2026-12-28 |
| 1.3.7 | Protection and tests | Apply policies, form requests, throttling and regression tests | Security checks and test suite | Shem Casul / John Kieth Fetiluna | 2026-12-28 |
| 1.4.1 | Progress reporting | Record completed work, next steps and blockers every week | MM-18, MM-19 | Lonie Wayne Licayan | 2026-12-30 |
| 1.4.2 | Control | Maintain RAID, change log and issue log | MM-20, MM-21, MM-22 | Lonie Wayne Licayan | 2026-12-30 |
| 1.4.3 | Testing | Run functional, validation and regression tests and retest fixes | MM-17 test evidence | John Kieth Fetiluna | 2026-12-30 |
| 1.4.4 | Performance | Compare planned and actual schedule and cost | MM-24, MM-25 | Lonie Wayne Licayan | 2026-12-30 |
| 1.5.1 | Acceptance | Run UAT and obtain sign-off | MM-26, MM-27 | Lonie Wayne Licayan / Joie Velasco | 2026-12-31 |
| 1.5.2 | Handover | Transfer access, setup, support notes and known issues | MM-27 handover pack | Lonie Wayne Licayan | 2026-12-31 |
| 1.5.3 | Lessons | Record what to repeat and avoid | MM-28 Lessons Learned | Lonie Wayne Licayan | 2026-12-31 |
| 1.5.4 | Closure | Confirm deliverables, benefits and formal closure | MM-29 Closure Report | Lonie Wayne Licayan | 2026-12-31 |

## Work Package Rules

1. A package is complete only when its deliverable exists and has been reviewed.
2. A package with an open high-priority defect is not complete.
3. Work that is not in this WBS requires an approved change request.
4. The Project Manager updates the board and the schedule when a package changes.
5. The QA tester signs off testing packages; the sponsor signs off closure.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | WBS and dictionary completed with owners, deliverables and dates | Lonie Wayne Licayan |
