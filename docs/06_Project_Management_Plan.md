---
title: "Project Management Plan"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-06"
version: "1.0"
status: "Final"
---

## 1. Project Summary

MoneyMate is a Laravel web application for student personal finance. It records income and expenses, calculates balances, tracks budgets and savings goals, posts recurring entries, sends alerts and reports, and supports optional Google integration. The project runs from 2026-11-22 to 2026-12-31 with a planning budget of PHP 64,000 over three years.

This plan integrates the subsidiary plans into one management baseline. Where a detail conflicts, the subsidiary plan named in the relevant section takes precedence.

## 2. Project Organisation

| Role | Name | Responsibility |
|---|---|---|
| Project Sponsor | Course Instructor / Faculty Adviser | Approves scope, budget, milestones and handover |
| Project Manager | Lonie Wayne Licayan | Plan, monitor, control, report and close |
| Backend Developer | Shem Casul | Application logic, database, security and integrations |
| UI/UX Designer and Frontend Developer | Thomas Bandoy | Screen design, views, charts and interaction quality |
| QA / Tester | John Kieth Fetiluna | Test coverage, defect evidence and retesting |
| Documentation Support | Radieh josh Rolida | Document review, board hygiene and evidence checks |
| Student User Representative | Joie Velasco | User feedback and acceptance testing |

The Project Manager may decide day-to-day technical and scheduling matters inside the approved baseline. Scope, budget, milestone or acceptance changes go to the sponsor through change control.

## 3. Lifecycle and Management Approach

The project uses a phase-based predictive lifecycle with short build iterations inside the executing phase. Each phase ends with a review and a decision to continue, correct or stop.

Management follows five practices:

1. **Scope control** — the requirements baseline in MM-05 and the WBS in MM-07 define the work. New features require a change request.
2. **Schedule control** — the ten-task plan in MM-08 is reviewed every Friday.
3. **Cost control** — the PHP 64,000 baseline in MM-09 is tracked with earned value in MM-25.
4. **Quality control** — the test plan in MM-17 defines acceptance and defect handling.
5. **Risk and issue control** — the register and RAID log are updated weekly.

## 4. Scope Baseline

The scope is the approved feature list in MM-05: authentication, Google sign-in, profile, settings, transactions, categories, budgets, goals, recurring entries, dashboard, reports, export, notifications, alerts, weekly summary and scheduled commands. The project also delivers the Word document set MM-00 to MM-29.

Out of scope: native mobile apps, public hosting, bank feeds, shared household accounts and hardware.

## 5. Schedule Baseline

| Milestone | Date |
|---|---|
| Requirements approved | 2026-12-01 |
| Design complete | 2026-12-07 |
| Core features complete | 2026-12-18 |
| All features complete | 2026-12-28 |
| Testing complete | 2026-12-30 |
| Handover and closure | 2026-12-31 |

The detailed task list is in MM-08. The critical path runs through charter confirmation, requirements, foundation build, money features, integrations, testing and handover.

## 6. Cost Baseline

| Item | Amount |
|---|---|
| Development | PHP 40,000 |
| Operation and support, three years | PHP 24,000 |
| **Total** | **PHP 64,000** |

Development is funded in Year 0. Operation is PHP 8,000 per year in Years 1 to 3. The business case forecasts PHP 120,000 of benefit per year from 25 users saving PHP 400 per month, a net present value of PHP 248,635 at 8 percent and payback inside Year 1.

## 7. Quality Management

Quality is built into the work, not inspected only at the end. Every high-priority requirement has an acceptance test. The QA tester runs functional and validation tests, records evidence on the Trello board and retests every fix. The release passes only when all high-priority tests pass and no high-priority defect is open.

Detailed test cases, environments and pass criteria are in MM-17. Defects are managed in MM-20.

## 8. Resource Management

The team is small and works in parallel. The backend developer owns data integrity, authorisation and scheduled jobs. The UI/UX designer owns the screen inventory and interaction quality. The tester owns evidence and regression checks. Detailed RACI, effort and training needs are in MM-10 and MM-11.

## 9. Communications Management

The team holds a weekly review every Friday and uses the Trello board for task status. The sponsor receives a written milestone summary and a demonstration. Defects are recorded with steps and screenshots. The full stakeholder, meeting and reporting plan is in MM-14.

## 10. Risk Management

Risks are identified at weekly reviews and recorded in MM-13. Each risk has a cause, warning sign, owner and response. High risks are escalated to the sponsor within two working days. The method and scales are in MM-12; the current risk, assumption, issue and dependency set is in MM-22.

## 11. Change Management

Any change to scope, schedule, cost, quality or acceptance goes through MM-21. The Project Manager logs the request, assesses the impact, records alternatives and obtains the required approval. Approved changes update the baseline documents and the traceability matrix before work continues.

## 12. Configuration and Document Management

The application source, migrations, tests and project documents are kept in the repository. Documents are written in Markdown with YAML front matter and rendered to Word with `docs/build.ps1`. Generated files in `docs/out/` are rebuilt, not hand-edited. Every document carries a version, date, owner and revision history.

## 13. Monitoring and Reporting

The Project Manager reports status every week using MM-19 and updates the performance dashboard in MM-24. Earned value is reported in MM-25. The board is the source of task status; the documents are the source of the approved baseline.

## 14. Closure

Closure requires user acceptance, a complete handover pack, no open high-priority defect, a lessons-learned review and sponsor approval. The closure report is MM-29.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Integrated management plan completed with baselines and subsidiary plans | Lonie Wayne Licayan |
