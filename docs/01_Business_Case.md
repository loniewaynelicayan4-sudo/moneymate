---
title: "Business Case"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-01"
version: "1.0"
status: "Draft"
---

## Executive Summary

### Project Overview

| Field | Value |
|---|---|
| **Project Name** | MoneyMate |
| **Project Sponsor** | [To be decided] |
| **Business Case Owner** | MoneyMate Project Team |
| **Date Prepared** | 2026-12-01 |
| **Executive Approval Required** | Yes |

### Investment Summary

| Measure | Value |
|---|---|
| **Total Investment Required** | PHP 64,000 over three years |
| **Development Cost (Year 0)** | PHP 40,000 |
| **Operating Cost (Years 1–3)** | PHP 8,000 per year |
| **Expected ROI** | 410% over three years |
| **Payback Period** | 0.4 years (within Year 1) |
| **Net Present Value (NPV)** | PHP 248,635 at an 8% discount rate |
| **Benefit-Cost Ratio** | 5.10 : 1 |

### Strategic Justification

MoneyMate supports the goal of giving every student a single, reliable view of their
money. It replaces scattered notes and spreadsheets with one record that produces
totals, warnings and reports automatically.

### Executive Recommendation

The team recommends approving MoneyMate with a budget of PHP 64,000 over three years.
The investment returns a positive net present value of PHP 248,635 at an 8 percent
discount rate and repays itself inside the first year.

---

## 1. Business Problem and Opportunity

### 1.1 Current Situation

Students track income and expenses in scattered notes and spreadsheets. There is no
single record, so totals by category and by month are hard to produce and easy to get
wrong. Overspending is usually noticed only after the money is gone.

### 1.2 Problem Statement

Manual tracking gives no automatic totals, no budget comparison and no early warning.
A student cannot answer "how much have I spent on food this month?" without rebuilding
the arithmetic by hand.

### 1.3 Pain Points

- Totals by category and month must be calculated manually and are frequently wrong.
- Overspending is noticed only after the budget is already exceeded.
- Savings goals are not tracked, so progress toward a target is unclear.
- Recurring bills are easy to forget until they are overdue.

**Cost of the problem.** The cost is time and missed opportunity rather than a direct
cash expense. No reliable baseline exists, so the benefit case below measures recovered
savings per user instead of avoided spend.

### 1.4 Opportunity

A single web application can record every transaction once and derive totals, budgets,
warnings and reports from that record. The same data supports recurring transactions,
savings goals and a weekly summary without additional manual work.

---

## 2. Business Objectives and Success Criteria

| Objective | Success Criterion | Measurement | Owner |
|---|---|---|---|
| One record for all money data | Transactions, categories, budgets and goals stored in one database | Data model review and feature tests | Backend developer |
| Visible monthly position | Dashboard shows income, expense and balance for the selected month | Dashboard review against source records | Frontend developer |
| Early warning | Alerts fire for large transactions, low balances, exceeded budgets and reached goals | Notification tests | Backend developer |
| Less manual work | Recurring transactions post and a weekly summary is emailed automatically | Scheduled command logs | Backend developer |
| Safe personal data | Each user can read and change only their own records | Authorisation feature tests | Tester/QA |
| Usable without help | A student records a transaction and sees it on the dashboard unaided | Acceptance test with a student user | Project manager |

---

## 3. Proposed Solution

### 3.1 Solution Description

MoneyMate is a Laravel web application served locally at `http://moneymate.localhost`
with a MySQL database. Users register or sign in with Google, record income and
expenses, set monthly budgets, define savings goals and review a monthly dashboard.

### 3.2 Core Capability Groups

1. **Record keeping** — transactions, system and user categories, and filters by type,
   date, category and amount. Business value: removes manual arithmetic.
2. **Planning and control** — monthly budgets per category, savings goals with
   contributions, and recurring transactions. Business value: turns records into
   forward-looking decisions.
3. **Insight and warning** — dashboard charts, reports, CSV export, in-app alerts and a
   weekly email summary. Business value: surfaces problems while they can still be fixed.

### 3.3 Technical Approach

| Aspect | Decision |
|---|---|
| **Platform** | PHP 8.4.1 or later, Laravel 13.17, MySQL, Laragon |
| **Integration Requirements** | Google OAuth for sign-in; Google Calendar sync for transactions |
| **Infrastructure Needs** | Local Laragon environment; no external hosting assumed |
| **Security Requirements** | Per-user authorisation on every record; hashed passwords; CSRF protection; no real personal data in test fixtures |
| **Scheduling** | Daily insights at 07:00, hourly recurring posting, weekly summary Mondays at 08:00 (Asia/Manila) |

---

## 4. Options Analysis

### 4.1 Options Considered

**Option 1 — Build MoneyMate**

- **Description:** Build the Laravel application described above.
- **Cost:** PHP 64,000 over three years.
- **Benefits:** One record for all money data; automatic warnings, reports and summaries.
- **Risks:** Delivery depends on an unconfirmed deadline and unconfirmed team.
- **Recommendation:** Recommended.

**Option 2 — Shared spreadsheet**

- **Description:** Keep a shared spreadsheet for income and expenses.
- **Cost:** No development cost; ongoing manual effort.
- **Benefits:** Immediate, familiar, no server required.
- **Risks:** No automatic warnings; errors accumulate; summaries take time.
- **Recommendation:** Not recommended as the long-term solution.

**Option 3 — Do nothing**

- **Description:** Keep current habits without a shared tool.
- **Cost:** None.
- **Benefits:** No effort.
- **Risks:** The problem remains unsolved and visibility does not improve.
- **Recommendation:** Not recommended.

### 4.2 Weighted Assessment

| Criterion | Weight | Option 1 | Option 2 | Option 3 |
|---|---|---|---|---|
| Cost | 20% | 3 | 5 | 5 |
| Benefit Realization | 30% | 5 | 2 | 1 |
| Risk Level | 20% | 3 | 2 | 2 |
| Implementation Complexity | 15% | 3 | 5 | 5 |
| Strategic Fit | 15% | 5 | 2 | 1 |
| **Weighted Total** | **100%** | **4.00** | **3.05** | **2.70** |

Option 1 scores highest on benefit realization and strategic fit, which carry the
greatest weight. The higher cost and complexity are accepted because the benefit case
repays the investment inside the first year.

---

## 5. Financial Analysis

### 5.1 Cost Estimate

| Item | Quantity or Hours | Rate | Total |
|---|---|---|---|
| Project management and coordination | 40 hours | PHP 150 per hour | PHP 6,000 |
| Backend development | 120 hours | PHP 150 per hour | PHP 18,000 |
| Frontend development and design | 60 hours | PHP 150 per hour | PHP 9,000 |
| Testing and quality assurance | 40 hours | PHP 150 per hour | PHP 6,000 |
| Configuration and deployment support | 1 lot | PHP 1,000 per lot | PHP 1,000 |
| Operation and support, Year 1 | 1 year | PHP 8,000 per year | PHP 8,000 |
| Operation and support, Year 2 | 1 year | PHP 8,000 per year | PHP 8,000 |
| Operation and support, Year 3 | 1 year | PHP 8,000 per year | PHP 8,000 |
| **Total** | | | **PHP 64,000** |

No domain, hosting or outsourced service appears in the project. Any later purchase
requires a change request.

### 5.2 Benefits

The benefit model assumes 25 active student users from Year 1. Each user is expected to
save PHP 400 more per month than before.

`25 users × PHP 400 per month × 12 months = PHP 120,000 per year`

These figures are estimates and require confirmation by the sponsor.

### 5.3 Discounted Cash Flow

Discount rate: 8 percent. All amounts in Philippine pesos.

| Item | Year 0 | Year 1 | Year 2 | Year 3 | Total |
|---|---|---|---|---|---|
| Costs | 40,000 | 8,000 | 8,000 | 8,000 | 64,000 |
| Discount factor | 1.00 | 0.93 | 0.86 | 0.79 | |
| Discounted costs | 40,000 | 7,407 | 6,859 | 6,351 | 60,617 |
| Benefits | 0 | 120,000 | 120,000 | 120,000 | 360,000 |
| Discounted benefits | 0 | 111,111 | 102,881 | 95,260 | 309,252 |
| Discounted net | (40,000) | 103,704 | 96,022 | 88,909 | **248,635** |
| Cumulative net | (40,000) | 63,704 | 159,726 | 248,635 | |

### 5.4 Financial Summary

| Measure | Result |
|---|---|
| **Net Present Value (NPV)** | PHP 248,635 (discount rate 8%) |
| **Internal Rate of Return (IRR)** | approximately 270% |
| **Payback Period** | 0.4 years (within Year 1) |
| **Return on Investment (ROI)** | 410% over three years |
| **Benefit-Cost Ratio** | 5.10 : 1 |

### 5.5 Sensitivity

| Scenario | NPV | IRR | Payback | Comment |
|---|---|---|---|---|
| Base Case | PHP 248,635 | ~270% | 0.4 years | 25 users saving PHP 400 per month |
| Best Case (+20% benefits) | PHP 310,485 | ~340% | 0.3 years | 30 users or higher monthly saving |
| Worst Case (−20% benefits) | PHP 186,785 | ~200% | 0.5 years | 20 users or lower monthly saving |

The recommendation holds in all three scenarios: NPV stays positive and payback stays
inside the first year.

---

## 6. Schedule and Milestones

| Milestone | Due Date | Status |
|---|---|---|
| Requirements approved | 2026-12-01 | Planned |
| Design complete | 2026-12-07 | Planned |
| Core features complete | 2026-12-18 | Planned |
| All features complete | 2026-12-28 | Planned |
| Testing complete | 2026-12-30 | Planned |
| Handover and closure | 2026-12-31 | Planned |

The plan starts on 2026-11-22 and finishes on 2026-12-31. These dates form a
provisional plan because the confirmed deadline is [To be decided]. The detailed task
list appears in the Project Schedule (MM-08).

---

## 7. Key Risks

| Risk | Effect | Response | Owner |
|---|---|---|---|
| Team and deadline are not confirmed | The plan cannot be approved | Confirm both before the kickoff meeting | [To be decided] |
| Google credentials are not configured | Google sign-in and calendar sync cannot be used | Configure credentials and test both flows | Backend developer |
| Benefits are only estimates | The business case may overstate value | Confirm user numbers and savings after release | [To be decided] |
| Local-only environment | No access from other devices | Decide the hosting approach | [To be decided] |
| Notification logic is complex | Alerts may fire late or twice | Cover thresholds with automated tests | Tester/QA |

The full risk treatment is recorded in the Risk Register (MM-13).

---

## 8. Stakeholder Impact

| Stakeholder | Impact of Change | Resistance | Engagement Strategy |
|---|---|---|---|
| Project sponsor | Approves budget and deadline | Medium | Monthly decision briefing |
| Student users | Replace notes and spreadsheets | Low | Short onboarding guide and in-app hints |
| Development team | Build and test the feature set | Low | Weekly progress review |
| Tester/QA | Verify every client-rendered page | Low | Test plan agreed before build |

No training budget is assumed. Onboarding is delivered through documentation and
in-app guidance.

---

## 9. Benefits Realization and Measurement

| Benefit | Target | Measurement | Owner | Frequency |
|---|---|---|---|---|
| Recovered monthly savings | PHP 400 per user | User survey and recorded savings | Sponsor | Quarterly |
| Time saved on tracking | 30 minutes per user per month | User survey | Project manager | Quarterly |
| Budget adherence | Fewer exceeded budgets per user | Budget alert counts | Backend developer | Monthly |
| Adoption | 25 active users in Year 1 | Active account count | Project manager | Monthly |

Benefit tracking starts after handover. The measurement owner reports to the sponsor
each quarter.

---

## 10. Assumptions and Dependencies

### 10.1 Assumptions

1. The team works at PHP 150 per hour as estimated.
2. At least 25 students use MoneyMate in Year 1.
3. Each active user saves PHP 400 per month compared with manual tracking.
4. Operation costs PHP 8,000 per year.
5. The local Laragon environment is sufficient for delivery and review.

### 10.2 Dependencies

1. **Google OAuth credentials**
   - **Impact if not met:** Google sign-in and calendar sync are unavailable.
   - **Mitigation:** Configure and test before the integration milestone.
2. **Sponsor approval of budget and deadline**
   - **Impact if not met:** The plan and business case remain provisional.
   - **Mitigation:** Escalate at the kickoff meeting.
3. **MySQL and Laragon environment**
   - **Impact if not met:** The application cannot run locally.
   - **Mitigation:** Confirm the environment during design.

---

## 11. Recommendation and Approval

### 11.1 Recommendation

Approve MoneyMate for development with a budget of PHP 64,000 over three years.

### 11.2 Rationale

The project delivers a positive net present value of PHP 248,635, repays its
investment inside the first year, and returns a benefit-cost ratio of 5.10 to 1. It
also replaces a manual process that produces late and unreliable information.

### 11.3 Next Steps

1. Sponsor confirms the budget, the deadline and the project manager.
2. Requirements are approved at the milestone on 2026-12-01.
3. Design begins, followed by the build, test and handover milestones.
4. Benefit measurement starts after handover.

### 11.4 Approvals Requested

| Approval | Amount or Scope |
|---|---|
| Budget Approval | PHP 64,000 over three years |
| Resource Approval | Project manager, backend developer, frontend developer, tester/QA |
| Timeline Approval | 2026-11-22 to 2026-12-31 (provisional) |

---

## Document Control

| Field | Value |
|---|---|
| Document Version | 1.0 |
| Last Updated | 2026-12-01 |
| Next Review Date | 2026-12-31 |
| Document Owner | MoneyMate Project Team |
| Approved By | [To be decided] |
| Approval Date | [To be decided] |

### Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Business case aligned to the Pandoc document set | MoneyMate Project Team |
