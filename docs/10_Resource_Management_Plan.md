---
title: "Resource Management Plan"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-10"
version: "1.0"
status: "Final"
---

## Purpose

This plan defines who does the work, how much time is available, and how the team will acquire, develop and manage its people.

## Organisation Chart

```text
Project Sponsor (Course Instructor / Faculty Adviser)
                    |
          Project Manager — Lonie Wayne Licayan
          /                 |                  \
Backend Developer     UI/UX and Frontend     QA / Tester
Shem Casul            Thomas Bandoy          John Kieth Fetiluna
          \                 |                  /
        Documentation Support — Radieh josh Rolida
        Student User Representative — Joie Velasco
```

## Roles and Responsibilities

| Name | Role | Responsibilities |
|---|---|---|
| Lonie Wayne Licayan | Project Manager | Plan, schedule, budget, risk, change control, status reporting and closure |
| Shem Casul | Backend Developer | Routes, controllers, models, migrations, policies, services, scheduled jobs and integrations |
| Thomas Bandoy | UI/UX Designer and Frontend Developer | Screen inventory, navigation, wireframes, Blade views, CSS, charts and interaction quality |
| John Kieth Fetiluna | QA / Tester | Test design, functional testing, validation testing, defect evidence and retesting |
| Radieh josh Rolida | Documentation Support | Document review, board administration, evidence checks and formatting |
| Joie Velasco | Student User Representative | Student feedback and user acceptance testing |
| Course Instructor / Faculty Adviser | Project Sponsor | Approval of scope, budget, milestones and acceptance |

## RACI Matrix

R = responsible, A = accountable, C = consulted, I = informed.

| Activity | Sponsor | Project Manager | Backend | UI/UX | QA |
|---|---|---|---|---|---|
| Charter and budget | A | R | C | C | I |
| Requirements and scope | A | R | C | C | C |
| Technical design | I | A | R | C | C |
| Screen design and prototype | I | A | C | R | C |
| Backend build | I | A | R | C | C |
| Frontend build | I | A | C | R | C |
| Test cases and execution | I | A | C | C | R |
| Defect triage and retest | I | A | R | R | R |
| Status reporting | I | R | C | C | C |
| Handover and closure | A | R | C | C | C |

## Effort and Capacity

| Person | November 2026 hours | December 2026 hours | Total |
|---|---|---|---|
| Lonie Wayne Licayan | 16 | 24 | 40 |
| Shem Casul | 32 | 88 | 120 |
| Thomas Bandoy | 16 | 44 | 60 |
| John Kieth Fetiluna | 4 | 36 | 40 |
| Radieh josh Rolida | 4 | 12 | 16 |
| Joie Velasco | 0 | 8 | 8 |

The team works in parallel where dependencies allow. Backend capacity is the main constraint because Shem Casul owns the data model, policies, scheduled jobs and integrations. The Project Manager protects that capacity by routing documentation, visual review and test evidence to the other members.

## Acquisition and Onboarding

All members are already part of the project team. Onboarding consists of:

1. A walkthrough of the charter, requirements and board.
2. Access to the repository and local environment.
3. A short demonstration of the document build command.
4. A review of the test evidence and defect workflow.
5. Agreement to the working rules in MM-11.

## Training Needs

| Need | Person | Support |
|---|---|---|
| Laravel policies, form requests and scheduled commands | Shem Casul | Existing code and Laravel documentation |
| Chart.js and Blade component patterns | Thomas Bandoy | Existing views and project components |
| PHPUnit feature tests and evidence capture | John Kieth Fetiluna | Existing test suite and test plan |
| Markdown and Pandoc document build | All | MM-00 and `docs/build.ps1` |
| Google OAuth setup | Shem Casul | Sponsor-supplied credentials and Google documentation |

## Performance and Recognition

The Project Manager reviews task completion weekly against the board and the schedule. Recognition is given for early defect discovery, clear evidence and work that unblocks another member. Persistent late work or unreported blockers are handled first as a capacity problem, then through the team charter.

## Release and Reassignment

A member who becomes unavailable must hand over their tasks, files and open decisions to the Project Manager. If the backend developer is unavailable, the Project Manager freezes new features and protects the critical path. No role is reassigned without telling the affected member and updating the RACI.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Resource plan completed with roles, RACI, effort and training needs | Lonie Wayne Licayan |
