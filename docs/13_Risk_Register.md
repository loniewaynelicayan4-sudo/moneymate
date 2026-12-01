---
title: "Risk Register"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-13"
version: "1.0"
status: "Final"
---

## 1. Purpose

This register records every known risk to MoneyMate, the assessment of each risk, the planned response, the owner, and the current status. It is the working risk list for the project and is reviewed every Friday by the Project Manager.

The assessment method and scales are defined in MM-12.

## 2. Register Conventions

- **ID** — `R-NN`, assigned in order of entry.
- **Score** — probability × impact on a 1–5 scale.
- **Priority** — Critical (20–25), High (12–19), Medium (6–11), Low (2–5).
- **Status** — Open, Monitoring, Mitigated, Realised, Closed.
- **Owner** — the person accountable for the response, not the person who noticed the risk.

## 3. Risk Register

| ID | Risk | Category | P | I | Score | Priority | Owner | Response | Trigger | Status |
|---|---|---|---|---|---|---|---|---|---|---|
| R-01 | Google OAuth credentials are not available before the integration test | INT | 4 | 4 | 16 | High | Shem Casul | Build and test with mocks; record the limitation; retest live when credentials arrive | Credentials still missing on 2026-12-21 | Open |
| R-02 | Dashboard, report, or chart totals disagree with the transaction list | DAT | 4 | 4 | 16 | High | Shem Casul | Add automated total checks; compare report and CSV figures before acceptance | Any totals mismatch in testing | Open |
| R-03 | A signed-in user can read or change another user's record | DAT | 4 | 5 | 20 | Critical | Shem Casul | Apply policies to every model; test cross-user access on every high-priority feature | A policy test fails or a query lacks a user scope | Open |
| R-04 | Scheduled recurring postings, daily insights, or weekly mail do not run | TEC | 3 | 4 | 12 | High | Shem Casul | Run the scheduler and queue worker in testing; add a command test | No posted entry or mail after a scheduled run | Open |
| R-05 | Open UI defects remain at handover | QUA | 4 | 3 | 12 | High | Thomas Bandoy / John Kieth Fetiluna | Triage the Document bugs card; fix and retest every open item | Any unfixed high-severity UI defect on 2026-12-28 | Open |
| R-06 | Backend capacity is overloaded near the deadline | RES | 3 | 4 | 12 | High | Lonie Wayne Licayan | Protect backend time; route documentation, visual review, and evidence checks to other members | Backend tasks behind by more than two days | Monitoring |
| R-07 | Validation gaps allow bad amounts, dates, or categories | QUA | 4 | 3 | 12 | High | John Kieth Fetiluna | Run the validation checklist; add form-request tests for each rule | A validation test fails or a bad record is saved | Open |
| R-08 | Local Laragon, PHP, or MySQL environment becomes unavailable | RES | 3 | 3 | 9 | Medium | Shem Casul | Keep a database backup and documented setup steps; record the working PHP version | Application cannot start or a migration fails | Monitoring |
| R-09 | A framework or package version differs from the documented stack | TEC | 2 | 4 | 8 | Medium | Shem Casul | Pin PHP 8.4.1+ and Laravel 13.17; check `composer show` before acceptance | A dependency upgrade breaks a feature | Monitoring |
| R-10 | Requirements are ambiguous or change during the build | SCO | 3 | 3 | 9 | Medium | Lonie Wayne Licayan | Baseline MM-05; route new features through MM-21 | A new feature request or an unclear acceptance test | Monitoring |
| R-11 | Test data is unrealistic, so defects are missed | QUA | 3 | 3 | 9 | Medium | John Kieth Fetiluna | Use normal, boundary, and invalid data for every feature | Tests pass but a real input fails | Open |
| R-12 | Student users find the application confusing on first use | USR | 3 | 3 | 9 | Medium | Thomas Bandoy | Run a guided walkthrough with the student representative; simplify labels and layout | A participant needs help to record a transaction | Open |
| R-13 | Mail delivery fails, so the weekly summary is not received | INT | 3 | 3 | 9 | Medium | Shem Casul | Test with a local mail catcher; record the production mail settings needed | No mail arrives in a test run | Open |
| R-14 | Google Calendar sync creates duplicate or missing events | INT | 2 | 3 | 6 | Medium | Shem Casul | Store one event record per transaction; test sync and disconnect | A transaction has zero or two events | Open |
| R-15 | A team member becomes unavailable | RES | 2 | 4 | 8 | Medium | Lonie Wayne Licayan | Cross-brief tasks; freeze new features if backend capacity is lost | A member misses two commitments | Monitoring |
| R-16 | Documentation contains stale facts or placeholders | DOC | 2 | 3 | 6 | Medium | Radieh josh Rolida | Check the document set against MM-00 before each build; rebuild with `docs/build.ps1` | Placeholder or stale date found in review | Open |
| R-17 | Scope creep adds features outside the approved baseline | SCO | 2 | 3 | 6 | Medium | Lonie Wayne Licayan | Hold the MM-05 baseline; require sponsor approval for additions | A request for a feature not in MM-05 | Monitoring |

## 4. Critical and High Risk Detail

### R-03 — Cross-user data exposure

This is the highest-severity risk because a failure would break privacy and trust. The response is preventive: every model that holds user data must have a policy, every query must scope to the signed-in user, and the automated suite must include a cross-user read and write attempt. The QA tester treats a failed isolation test as a release blocker.

### R-01 — Google credentials

The project can still be accepted without live Google testing if the limitation is recorded. The team will build the integration against the documented OAuth contract, test the callback and token handling with mocks, and retest live if credentials arrive before 2026-12-21.

### R-02 — Total accuracy

Totals are the core value of a finance tracker. The team compares four sources for every tested month: the transaction list, the dashboard summary, the report chart, and the exported CSV. Any disagreement is logged as a defect.

### R-05 — Open UI defects

The **Document bugs** card holds the observed UI issues. At 2026-12-01 the explicit open item is a click-target problem: only the text label responds, not the full field box. The team will fix it, retest it, and mark the comment fixed before handover.

## 5. Monitoring

| Activity | Frequency | Owner |
|---|---|---|
| Register review | Weekly, Friday | Lonie Wayne Licayan |
| Technical risk update | Weekly | Shem Casul |
| Quality and defect risk update | Weekly | John Kieth Fetiluna |
| Usability risk update | Weekly | Thomas Bandoy |
| Escalation of critical risks | Within one working day | Lonie Wayne Licayan |

## 6. Closed and Realised Risks

| ID | Risk | Outcome | Closed |
|---|---|---|---|
| — | — | No risks closed at 2026-12-01 | — |

## Approval

| Name | Role | Signature | Date |
|---|---|---|---|
| Lonie Wayne Licayan | Project Manager | | 2026-12-01 |
| Course Instructor / Faculty Adviser | Project Sponsor | | 2026-12-01 |

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Register created with 17 assessed risks and owners | Lonie Wayne Licayan |
