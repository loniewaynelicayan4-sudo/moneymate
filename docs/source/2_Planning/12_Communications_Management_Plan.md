---
title: Communications Management Plan
project: MoneyMate
author: To be decided
version: 1.0
date: 2026-11-22
status: Draft
---
# Communication Needs

| Stakeholder | Information Needed | Method | Frequency | Owner |
|---|---|---|---|---|
| [To be decided] | Budget, milestones, and risks | Written report | Weekly | [To be decided] |
| [To be decided] | Task status and blockers | Weekly review | Weekly | [To be decided] |
| [To be decided] | Requirements and design changes | Short written note | When needed | [To be decided] |
| [To be decided] | Defects and test results | Issue Log | Every test run | [To be decided] |
| [To be decided] | Release and usage guidance | Handover note | At closure | [To be decided] |

# Meetings

| Meeting | Purpose | Frequency | Owner |
|---|---|---|---|
| Kickoff meeting | Confirm goal, roles, and plan | Once | [To be decided] |
| Weekly review | Review progress and issues | Every Friday | [To be decided] |
| Test checkpoint | Review test results and defects | Before handover | [To be decided] |
| Phase exit review | Decide whether to continue | At each phase end | [To be decided] |

# Reports

The weekly Progress Report records completed work, next steps, and issues. The Milestone Report records the state of each milestone. The Final Project Report summarises the whole project.

Reports are stored in docs/source under the matching phase folder.

# Tools and Project Web Site or Shared Folder

The local address of the application is http://moneymate.localhost. The shared project folder is C:/laragon/www/moneymate.

The chat or shared drive used by the team is [To be decided].

# Document Storage and Naming

Source documents are stored in docs/source with the file names from tools/docowment/references/doc-outlines.md. Built Word files are stored in the matching folder one level above source. Charts are stored in docs/source/assets.

Only the Markdown source files are edited. The build command is python tools/docowment/scripts/build_all.py docs.

# Escalating Issues

A blocker that lasts more than two working days goes to the project manager. A change to scope, time, cost, or quality goes to the Change Control Board.

The sponsor is contacted when a milestone moves or a new risk becomes high. The sponsor is [To be decided].

# Glossary

- Blade: the template engine used to build the application screens.
- Eloquent: the Laravel object-relational mapper used for database records.
- Form Request: a Laravel class that validates input before a controller uses it.
- PHPUnit: the test framework used by the project.
- Policy: a Laravel class that decides whether a user may perform an action.

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate communications plan | To be decided |
