---
title: Project Selection
project: MoneyMate
author: To be decided
version: 1.0
date: 2026-11-22
status: Draft
---
# Strategic Context

MoneyMate supports the goal of helping students build practical money habits. The application uses a school-related profile through student and school fields in the user records.

The course or organization goal that this project supports is [To be decided]. The sponsor is [To be decided].

# SWOT Analysis

| Category | Item |
|---|---|
| Strengths | The application already covers transactions, budgets, reports, goals, and warnings. It uses a well-known framework and a local database. |
| Strengths | Feature tests cover the main parts of the application. |
| Weaknesses | The team, deadline, and methodology are not yet confirmed. Google credentials are not configured in the example environment file. |
| Weaknesses | The application runs locally and has no confirmed hosting. |
| Opportunities | Students can use one tool for all personal money records. Google Calendar sync and a weekly summary add value. |
| Opportunities | The feature set can grow after release. |
| Threats | Students may not adopt a new tool without guidance. Google API limits may affect calendar sync. |

# Potential Projects Identified

| Project | Need It Addresses | Type |
|---|---|---|
| MoneyMate | Students need one place to record money, budgets, and goals | Opportunity |
| Shared spreadsheet | Students need a simple expense list | Problem |
| Do nothing | No change is made to current habits | Problem |

# Selection Criteria and Weights

| Criterion | Weight % |
|---|---|
| Benefit to students | 30 |
| Ease of use | 20 |
| Build effort | 20 |
| Cost | 15 |
| Maintainability | 15 |
| Total | 100 |

# Weighted Scoring Model

Scores use a scale from 1, which is poor, to 5, which is excellent.

| Criterion | Weight | MoneyMate | Shared spreadsheet | Do nothing |
|---|---|---|---|---|
| Benefit to students | 0.30 | 5 | 3 | 1 |
| Ease of use | 0.20 | 4 | 3 | 2 |
| Build effort | 0.20 | 3 | 5 | 5 |
| Cost | 0.15 | 4 | 5 | 5 |
| Maintainability | 0.15 | 4 | 3 | 1 |
| Weighted total | 1.00 | 4.10 | 3.70 | 2.60 |

MoneyMate has the highest weighted total. The team therefore recommends it.

# Need, Funding, and Will Check

| Question | Answer |
|---|---|
| Is there a real need? | Yes. Students need a single record for income, expenses, budgets, and savings. |
| Is funding available? | Not confirmed. The budget is an estimate: [To be decided]. |
| Is there support from the sponsor? | Not confirmed: [To be decided]. |

# Balanced Scorecard

The team has not confirmed whether a balanced scorecard is required: [To be decided]. The measures below are a working proposal.

| Perspective | Goal | Measure |
|---|---|---|
| Customer | Students can manage their money in one place | Number of active student users |
| Financial | Benefits exceed costs | Net present value from the Business Case |
| Internal | Releases are stable | Percentage of feature tests that pass |
| Growth and learning | The team can maintain the application | Number of team members able to change each feature |

# Decision and Reason

MoneyMate is selected. It scores highest because it addresses the need directly and can be maintained after release. The do-nothing option leaves the problem unsolved.

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate project selection | To be decided |
