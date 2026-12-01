---
title: "Communication Plan"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-14"
version: "1.0"
status: "Final"
---

## 1. Purpose

This plan defines how the MoneyMate team communicates with each other, with the sponsor, and with student users. It covers who needs what information, when, in which channel, and who owns each message.

## 2. Communication Objectives

1. Keep every member aware of the current task, the next task, and any blocker.
2. Give the sponsor enough evidence to approve each milestone without a long meeting.
3. Record decisions so the team does not relitigate them.
4. Report defects with enough detail to reproduce and fix them.
5. Keep the board, the documents, and the code consistent.

## 3. Stakeholders and Needs

| Stakeholder | Role | Information need | Preferred channel |
|---|---|---|---|
| Course Instructor / Faculty Adviser | Project Sponsor | Milestone evidence, budget, risks, acceptance decision | Written summary plus demonstration |
| Lonie Wayne Licayan | Project Manager | Full status, blockers, decisions, evidence | Board, repository, team chat |
| Shem Casul | Backend Developer | Requirements, data rules, defect reports, integration details | Board, team chat, code review |
| Thomas Bandoy | UI/UX Designer and Frontend Developer | Screen scope, usability feedback, defect screenshots | Board, design review, team chat |
| John Kieth Fetiluna | QA / Tester | Acceptance criteria, test data, running build, fix status | Board, test checkpoint |
| Radieh josh Rolida | Documentation Support | Document status, evidence links, review comments | Document review, team chat |
| Joie Velasco | Student User Representative | What to test, how to give feedback, when acceptance happens | Guided walkthrough, chat |
| Student users | Primary users | How to use the application, what changed | In-app help, onboarding guide |

## 4. Communication Matrix

| Information | Audience | Owner | Frequency | Channel | Format |
|---|---|---|---|---|---|
| Daily task status | Team | Each member | Daily during build | Trello board | Card movement and comments |
| Weekly progress | Team and sponsor | Lonie Wayne Licayan | Friday | Written report and chat | MM-19 Status Report |
| Milestone evidence | Sponsor | Lonie Wayne Licayan | At each milestone | Demonstration | Live walkthrough plus summary |
| Design review | Thomas Bandoy, Shem Casul, John Kieth Fetiluna | Thomas Bandoy | Before screen acceptance | Meeting | Screen walkthrough and notes |
| Test checkpoint | QA and developers | John Kieth Fetiluna | Before handover | Meeting | Test results and defect list |
| Defect report | Developer and QA | John Kieth Fetiluna | When found | Trello **Document bugs** card | Steps, expected, actual, screenshot |
| Change request | Sponsor and team | Lonie Wayne Licayan | When a baseline changes | Written form | MM-21 Change Request Form |
| Risk update | Team and sponsor | Lonie Wayne Licayan | Weekly | Register and report | MM-13 and MM-19 |
| Acceptance | Sponsor and student representative | Lonie Wayne Licayan | Before closure | Session and form | MM-26 and MM-27 |

## 5. Meetings

### 5.1 Weekly Team Review

- **When:** Friday, 30–45 minutes.
- **Attendees:** Lonie Wayne Licayan (chair), Shem Casul, Thomas Bandoy, John Kieth Fetiluna, Radieh josh Rolida.
- **Agenda:** last actions, board status, blockers, risks, defects, next week's commitments, decisions.
- **Output:** decisions with owners and dates, recorded in the board and the status report.

### 5.2 Design Review

- **When:** before a screen is accepted.
- **Attendees:** Thomas Bandoy, Shem Casul, John Kieth Fetiluna.
- **Agenda:** screen purpose, layout, labels, click targets, empty and error states, consistency with other screens.
- **Output:** accepted screen or a list of fixes.

### 5.3 Test Checkpoint

- **When:** before handover and after each fix round.
- **Attendees:** John Kieth Fetiluna, Shem Casul, Thomas Bandoy, Lonie Wayne Licayan.
- **Agenda:** test results, open defects, retest evidence, release recommendation.
- **Output:** release decision and a retest list.

### 5.4 Milestone Demonstration

- **When:** at each milestone.
- **Attendees:** sponsor, whole team, student representative.
- **Agenda:** what was built, what was tested, what remains, decision required.
- **Output:** sponsor approval or a corrective action.

## 6. Reports

| Report | Owner | Frequency | Audience | Content |
|---|---|---|---|---|
| Status Report (MM-19) | Lonie Wayne Licayan | Weekly | Team and sponsor | Progress, schedule, budget, risks, issues, next steps |
| Execution Status Report (MM-18) | Lonie Wayne Licayan | Per phase | Sponsor | Phase accomplishments, resources, deliverables, quality |
| Risk Register (MM-13) | Lonie Wayne Licayan | Weekly | Team | Risk score, owner, response, status |
| Test Plan and results (MM-17) | John Kieth Fetiluna | Per test round | Team | Cases, results, defects, coverage |
| EVM Dashboard (MM-25) | Lonie Wayne Licayan | Weekly | Sponsor | Planned and earned value, cost and schedule indices |
| Closure Report (MM-29) | Lonie Wayne Licayan | Once | Sponsor | Final performance, acceptance, lessons, sign-off |

## 7. Tools and Channels

| Tool | Use | Rule |
|---|---|---|
| Trello board | Task status, defects, checklists, due dates | Move a card only when the evidence exists |
| Group chat | Quick questions and blockers | Same-day response during working hours |
| Repository | Code, migrations, tests, documents | Commit with a clear message; do not force-push |
| Document review | Comments on project documents | Resolve within one working day |
| Email | Sponsor summaries and formal notices | Use a clear subject with the project name |

## 8. Communication Standards

- State the task, the problem, what was tried, and what is needed.
- Use dates in YYYY-MM-DD format and the Asia/Manila timezone.
- Attach a screenshot for every UI defect.
- Do not put real personal or financial data in screenshots or messages.
- Record a decision in writing the same day it is made.
- Escalate a blocker on the day it appears.

## 9. Roles and Responsibilities

| Activity | Sponsor | Project Manager | Backend | UI/UX | QA | Documentation |
|---|---|---|---|---|---|---|
| Weekly report | I | R | C | C | C | C |
| Milestone demo | A | R | C | C | C | I |
| Design review | I | A | C | R | C | I |
| Defect reporting | I | A | C | C | R | I |
| Change request | A | R | C | C | C | I |
| Risk update | I | R | C | C | C | C |
| Document review | I | A | C | C | C | R |

R = responsible, A = accountable, C = consulted, I = informed.

## 10. Plan Maintenance

The Project Manager reviews this plan at each phase gate. A change to a meeting, a report, or a channel is recorded in the revision history. Communication problems are discussed at the weekly review and, if repeated, added to the lessons learned log.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Communication plan completed with stakeholders, meetings, reports, and standards | Lonie Wayne Licayan |
