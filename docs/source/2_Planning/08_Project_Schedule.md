---
title: Project Schedule
project: MoneyMate
author: To be decided
version: 1.1
date: 2026-11-22
status: Draft
---
# Overview

The schedule covers the work from 2026-11-22 to 2026-12-31. The confirmed deadline is [To be decided], so these dates form a provisional plan.

Dates use the YYYY-MM-DD format. Task T1 starts the plan and task T10 closes it.

Task T7 covers the scheduled commands confirmed in the code: daily insights, hourly recurring posting, and Monday weekly summaries. These additions do not change the task dates or the critical path.

# Milestone List

| Milestone | Due Date | Owner | Status |
|---|---|---|---|
| Requirements approved | 2026-12-01 | [To be decided] | Planned |
| Design complete | 2026-12-07 | [To be decided] | Planned |
| Core features complete | 2026-12-18 | [To be decided] | Planned |
| All features complete | 2026-12-28 | [To be decided] | Planned |
| Testing complete | 2026-12-30 | [To be decided] | Planned |
| Handover and closure | 2026-12-31 | [To be decided] | Planned |

# Task Schedule

| ID | Task | Start | End | Duration | Owner | Depends On |
|---|---|---|---|---|---|---|
| T1 | Confirm charter, team, and budget | 2026-11-22 | 2026-11-24 | 3 | [To be decided] | - |
| T2 | Collect and approve requirements | 2026-11-25 | 2026-12-01 | 7 | [To be decided] | T1 |
| T3 | Design database, views, and integrations | 2026-11-30 | 2026-12-07 | 8 | [To be decided] | T2 |
| T4 | Build authentication, profile, and settings | 2026-12-02 | 2026-12-11 | 10 | [To be decided] | T2 |
| T5 | Build transactions, categories, and budgets | 2026-12-08 | 2026-12-18 | 11 | [To be decided] | T3, T4 |
| T6 | Build dashboard, reports, and export | 2026-12-14 | 2026-12-22 | 9 | [To be decided] | T5 |
| T7 | Build recurring items, goals, and notifications | 2026-12-14 | 2026-12-24 | 11 | [To be decided] | T5 |
| T8 | Integrate Google sign-in and calendar sync | 2026-12-21 | 2026-12-28 | 8 | [To be decided] | T7 |
| T9 | Run tests and fix defects | 2026-12-23 | 2026-12-30 | 8 | [To be decided] | T6, T8 |
| T10 | Hand over and close the project | 2026-12-31 | 2026-12-31 | 1 | [To be decided] | T9 |

# Gantt Chart

![Figure 1. Gantt chart for the MoneyMate schedule](../assets/gantt.png)

# Network Diagram and Critical Path

![Figure 2. Network diagram for MoneyMate with the critical path in red](../assets/network.png)

The critical path is T1, T2, T4, T5, T7, T8, T9, and T10, which totals 59 days. Any delay on these tasks delays the handover.

# Schedule Assumptions

- The confirmed deadline is [To be decided]. The dates above are a plan, not an approved deadline.
- The team works in parallel where tasks do not depend on each other.
- Google credentials are available before task T8 starts: [To be decided].
- The local Laragon and MySQL environment is available throughout.

# How the Schedule Is Tracked and Changed

The project manager reviews the schedule every Friday. Actual dates are recorded in the weekly Progress Report.

A change of more than three days needs a change request and sponsor approval. The approver is [To be decided].

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate schedule | To be decided |
| 1.1 | 2026-11-22 | Reviewed tasks against the verified feature set; dates and critical path unchanged | To be decided |
