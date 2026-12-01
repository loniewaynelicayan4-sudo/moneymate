---
title: "Project Schedule"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-08"
version: "1.0"
status: "Final"
---

## Overview

The schedule covers MoneyMate from 2026-11-22 to 2026-12-31. It uses ten tasks (T1–T10), six milestones and one critical path. Dates use the YYYY-MM-DD format and the Asia/Manila timezone.

The plan is a working baseline. Actual dates are recorded in the weekly status report (MM-19).

## Milestone List

| Milestone | Date | Owner | Status at 2026-12-01 |
|---|---|---|---|
| Requirements approved | 2026-12-01 | Lonie Wayne Licayan | Complete |
| Design complete | 2026-12-07 | Shem Casul / Thomas Bandoy | In progress |
| Core features complete | 2026-12-18 | Shem Casul | On track |
| All features complete | 2026-12-28 | Shem Casul | Planned |
| Testing complete | 2026-12-30 | John Kieth Fetiluna | In progress |
| Handover and closure | 2026-12-31 | Lonie Wayne Licayan | Planned |

## Task Schedule

| ID | Task | Start | End | Days | Owner | Depends on | Status |
|---|---|---|---|---|---|---|---|
| T1 | Confirm charter, sponsor, team and budget | 2026-11-22 | 2026-11-24 | 3 | Lonie Wayne Licayan | — | Complete |
| T2 | Collect, write and approve requirements | 2026-11-25 | 2026-12-01 | 7 | Lonie Wayne Licayan / John Kieth Fetiluna | T1 | Complete |
| T3 | Design database, screens and integrations | 2026-11-30 | 2026-12-07 | 8 | Shem Casul / Thomas Bandoy | T2 | In progress |
| T4 | Build authentication, profile and settings | 2026-12-02 | 2026-12-11 | 10 | Shem Casul / Thomas Bandoy | T2 | In progress |
| T5 | Build transactions, categories, balance, budgets and goals | 2026-12-08 | 2026-12-18 | 11 | Shem Casul | T3, T4 | In progress |
| T6 | Build dashboard, reports, charts and export | 2026-12-14 | 2026-12-22 | 9 | Shem Casul / Thomas Bandoy | T5 | Planned |
| T7 | Build recurring entries, notifications and insights | 2026-12-14 | 2026-12-24 | 11 | Shem Casul | T5 | Planned |
| T8 | Integrate Google sign-in and Calendar sync | 2026-12-21 | 2026-12-28 | 8 | Shem Casul | T7 | Planned |
| T9 | Run functional, validation and regression tests | 2026-12-23 | 2026-12-30 | 8 | John Kieth Fetiluna | T6, T8 | In progress |
| T10 | Hand over, obtain acceptance and close | 2026-12-31 | 2026-12-31 | 1 | Lonie Wayne Licayan | T9 | Planned |

## Network and Critical Path

```text
T1 → T2 → T4 → T5 → T7 → T8 → T9 → T10
             ↘ T3 ↗        ↘ T6 ↗
```

The critical path is **T1 → T2 → T4 → T5 → T7 → T8 → T9 → T10**. It totals 59 days of dependent work. A delay on any critical task moves the handover date unless the team compresses later work or obtains an approved schedule change.

T3 and T6 have float and can absorb small delays without moving T10, provided T5 and T9 still start on time.

## Dependencies

| Dependency | Needed by | Effect if late | Owner |
|---|---|---|---|
| Team and sponsor confirmed | T1 | Plan cannot be baselined | Lonie Wayne Licayan |
| Requirements approved | T2 | Design and build lack a stable scope | Lonie Wayne Licayan |
| Laragon, PHP 8.5 and MySQL working | T3 | Application cannot run or be tested | Shem Casul |
| Google OAuth credentials | T8 | Live Google flows cannot be tested | Shem Casul |
| Test data and student participants | T9 | UAT cannot prove usability | John Kieth Fetiluna |

## Schedule Assumptions

- The team works in parallel where tasks do not depend on each other.
- The local environment remains available throughout the project.
- Google credentials are supplied before T8 begins.
- The sponsor reviews milestone evidence within one working day.
- No public hosting is required for acceptance.

## Tracking and Change Control

The Project Manager reviews the schedule every Friday and records actual dates in MM-19. A slippage of more than three days on a critical task triggers a recovery plan. A change to a milestone, deadline or scope requires approval through MM-21.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Schedule baselined with ten tasks, milestones, dependencies and critical path | Lonie Wayne Licayan |
