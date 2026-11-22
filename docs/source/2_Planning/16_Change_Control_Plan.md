---
title: Change Control Plan
project: MoneyMate
author: To be decided
version: 1.0
date: 2026-11-22
status: Draft
---
# Purpose

This plan controls changes to MoneyMate. It keeps scope, time, cost, and quality consistent when someone asks for a change.

# Change Process

1. Submit a change request with an ID, date, description, reason, and requester.
2. Evaluate the effect on scope, time, cost, quality, and risk.
3. Record the alternatives considered and the recommendation.
4. Decide to approve, reject, or defer the request.
5. Update the affected documents and rebuild them.
6. Tell every stakeholder the decision and the new dates or costs.

# Change Control Board

| Name | Role |
|---|---|
| [To be decided] | Project Manager |
| [To be decided] | Project Sponsor |
| [To be decided] | Tester/QA |

# Who Can Approve What

| Type of Change | Approver | Time Limit |
|---|---|---|
| Text or formatting correction | Project Manager | 1 working day |
| Feature or design change | Project Manager and Sponsor | 3 working days |
| Deadline or milestone change | Sponsor | 3 working days |
| Budget change | Sponsor | 3 working days |
| Test scope change | Tester/QA and Project Manager | 2 working days |

# Configuration Management

Source documents under docs/source are controlled. Each file has a version and date in its header. File names follow the outlines in tools/docowment.

Word documents are built files and are never edited by hand. If a build warns that a Word file was edited, the changes are copied into the Markdown source before a forced rebuild.

Application code is outside this document change process. Code changes follow the project conventions in AGENTS.md, and they may trigger a document change.

# How Changes Are Communicated

The project manager sends the decision to the stakeholders listed in the Communications Management Plan. Approved changes are added to the next weekly Progress Report.

The Change Log below is updated on the same day as the decision.

# Change Log

| ID | Date | Description | Requested By | Decision | Status |
|---|---|---|---|---|---|
| CR-001 | 2026-11-22 | Initial document set created from the existing MoneyMate application | [To be decided] | Approved | Closed |

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate change control plan | To be decided |
