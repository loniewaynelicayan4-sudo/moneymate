---
title: "Risk Management Plan"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-12"
version: "1.0"
status: "Final"
---

## 1. Purpose and Scope

This plan defines how the MoneyMate team identifies, assesses, responds to, and monitors risk from 2026-11-22 to 2026-12-31. It applies to the Laravel application, the MySQL database, the Google integration, the test programme, and the project documentation set.

The plan does not cover business risks outside the project, such as changes to the course timetable or the sponsor's grading policy. Those are recorded as assumptions and escalated to the sponsor if they affect delivery.

## 2. Risk Management Approach

Risk management is a weekly activity, not a one-time workshop. The team follows five steps:

1. **Identify** risks at planning sessions, weekly reviews, design reviews, and test checkpoints.
2. **Assess** each risk for probability and impact and calculate a score.
3. **Plan a response** with an owner, an action, and a due date.
4. **Monitor** the trigger conditions and update the status each week.
5. **Close** the risk when it can no longer occur or has been realised and handled.

The Project Manager maintains the register in MM-13 and reviews it every Friday. The QA tester adds technical and test risks. The backend developer adds data, security, and integration risks. The UI/UX designer adds usability and screen risks.

## 3. Risk Categories

| Code | Category | Examples in MoneyMate |
|---|---|---|
| TEC | Technical | Framework version mismatch, migration failure, scheduled job failure |
| DAT | Data | Incorrect balance, lost transaction, cross-user data exposure |
| INT | Integration | Google OAuth unavailable, calendar sync failure, mail delivery failure |
| QUA | Quality | Incomplete validation, untested edge case, regression after a fix |
| SCH | Schedule | Late requirement, blocked task, unavailable team member |
| RES | Resource | Backend capacity constraint, environment outage |
| SCO | Scope | Unapproved feature request, unclear acceptance criteria |
| USR | User and usability | Confusing screen, inaccessible control, poor first-use experience |
| DOC | Documentation | Missing evidence, stale document, inconsistent project facts |

## 4. Assessment Scales

### 4.1 Probability

| Level | Label | Definition |
|---|---|---|
| 5 | Almost certain | Expected to occur; already observed |
| 4 | Likely | More likely than not |
| 3 | Possible | Could occur during the project |
| 2 | Unlikely | Small chance |
| 1 | Rare | Only in exceptional circumstances |

### 4.2 Impact

| Level | Label | Definition |
|---|---|---|
| 5 | Severe | Handover blocked, data lost, or scope cannot be delivered |
| 4 | Major | Milestone missed, major rework, or sponsor escalation |
| 3 | Moderate | Task delayed, workaround needed, quality reduced |
| 2 | Minor | Small delay or cosmetic defect |
| 1 | Negligible | No material effect |

### 4.3 Score and Priority

Score = probability × impact. Priority is assigned from the score:

| Score | Priority | Response requirement |
|---|---|---|
| 20–25 | Critical | Immediate response plan; sponsor informed within one working day |
| 12–19 | High | Detailed response plan; reviewed weekly by the Project Manager |
| 6–11 | Medium | Basic response plan; reviewed weekly by the risk owner |
| 2–5 | Low | Monitor only |
| 1 | Very low | Document only |

## 5. Response Strategies

### 5.1 Threats

- **Avoid** — change the plan so the risk cannot occur.
- **Mitigate** — reduce the probability or impact.
- **Transfer** — move the impact to another party where a contract exists.
- **Accept** — acknowledge the risk and hold a contingency.

### 5.2 Opportunities

- **Exploit** — make the opportunity certain.
- **Enhance** — increase the probability or benefit.
- **Share** — involve a partner who can capture the benefit.
- **Accept** — take advantage if it occurs.

## 6. Roles and Responsibilities

| Role | Name | Risk responsibility |
|---|---|---|
| Project Sponsor | Course Instructor / Faculty Adviser | Approves critical responses and accepts residual risk at handover |
| Project Manager | Lonie Wayne Licayan | Owns the register, runs weekly reviews, escalates critical risks |
| Backend Developer | Shem Casul | Owns technical, data, security, and integration risks |
| UI/UX Designer and Frontend Developer | Thomas Bandoy | Owns usability, screen, and interaction risks |
| QA / Tester | John Kieth Fetiluna | Owns quality and test-coverage risks; verifies mitigations |
| Documentation Support | Radieh josh Rolida | Owns documentation and evidence risks |
| Student User Representative | Joie Velasco | Raises user-experience risks from a student perspective |

Escalation: a risk with a score of 20 or more, or any risk that threatens the 2026-12-31 handover, goes to the sponsor within one working day with the response options and a recommendation.

## 7. Monitoring and Reporting

- The register is reviewed at the Friday team review.
- Each risk has a trigger condition so the team knows when it is becoming real.
- New risks are added within one working day of being identified.
- Closed risks stay in the register with a closure note for audit.
- The weekly status report (MM-19) summarises changes to high and critical risks.
- The performance review (MM-24) reports risk exposure against the plan.

## 8. Risk Register Summary

The full register is in MM-13. The highest current exposures at 2026-12-01 are:

| ID | Risk | Score | Priority | Owner | Response |
|---|---|---|---|---|---|
| R-01 | Google OAuth credentials are unavailable for live testing | 16 | High | Shem Casul | Test with mocks, record the limitation, retest when credentials arrive |
| R-02 | Report or chart totals disagree with the transaction list | 16 | High | Shem Casul | Compare totals in tests; fix the query before acceptance |
| R-03 | A user can read or change another user's record | 20 | Critical | Shem Casul | Policy tests on every model; review every new query |
| R-04 | Scheduled recurring postings or weekly mail do not run | 12 | High | Shem Casul | Run scheduler and queue worker during testing |
| R-05 | Open UI defects remain at handover | 12 | High | Thomas Bandoy / John Kieth Fetiluna | Triage the Document bugs card and retest every fix |
| R-06 | Backend capacity is overloaded near the deadline | 12 | High | Lonie Wayne Licayan | Protect backend time; route documentation and visual review elsewhere |
| R-07 | Validation gaps allow bad amounts, dates, or categories | 12 | High | John Kieth Fetiluna | Run the validation checklist and add form-request tests |
| R-08 | Local environment or database becomes unavailable | 9 | Medium | Shem Casul | Keep a backup and documented setup steps |

## 9. Tools and Techniques

The team uses the Trello board for task and defect tracking, the repository for code and test evidence, and the project document set for baselines. Risk workshops are short and focused: a ten-minute review in the weekly meeting plus a deeper review before each milestone. No paid risk software is used.

## 10. Integration with Project Management

Risk affects scope, schedule, cost, and quality. When a risk is realised it becomes an issue in MM-20 and, if it changes a baseline, a change request in MM-21. The RAID log (MM-22) gives one view of risks, assumptions, issues, and dependencies. The EVM dashboard (MM-25) shows the schedule and cost effect of realised risks.

## 11. Continuous Improvement

At closure the team records which risks occurred, which responses worked, and which warnings were missed. Those lessons feed MM-28 and improve the next project's risk approach.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Risk management plan completed with scales, roles, and current exposures | Lonie Wayne Licayan |
