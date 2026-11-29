---
title: Issue Log
project: MoneyMate
author: To be decided
version: 1.3
date: 2026-11-29
status: Draft
---
# Purpose

This log records issues that affect MoneyMate. An issue is a problem that needs an owner and a due date.

# Issues

| ID | Date Raised | Issue | Raised By | Owner | Priority | Due Date | Status | Resolution |
|---|---|---|---|---|---|---|---|---|
| I-001 | 2026-11-22 | Team members and roles are not named | Document generation | [To be decided] | High | Before task T1 closes | Open | Confirm the team and update the Charter and plans |
| I-002 | 2026-11-22 | Confirmed deadline is not available | Document generation | [To be decided] | High | Before task T1 closes | Open | Obtain the date and update the Schedule and milestones |
| I-003 | 2026-11-22 | Budget is not approved | Document generation | [To be decided] | High | Before task T1 closes | Open | Present the Business Case and record approval |
| I-004 | 2026-11-22 | Google OAuth credentials are absent from the example environment file | Document generation | [To be decided] | Medium | Before task T8 starts | Open | Supply credentials in the local environment only |
| I-005 | 2026-11-22 | Methodology is not confirmed | Document generation | [To be decided] | Medium | Before task T2 closes | Open | Confirm the method and add Scrum documents if Scrum is used |
| I-006 | 2026-11-29 | Laragon selected PHP 8.3.37 while installed packages require PHP 8.4.1 or later | Health check | [To be decided] | High | 2026-11-29 | Resolved | Laragon CLI and Apache now select PHP 8.5.13 |
| I-007 | 2026-11-29 | MySQL was not running, so the application could not connect to its database | Health check | [To be decided] | High | 2026-11-29 | Resolved | Started MySQL 8.4.3; migrations and tests were confirmed |
| I-008 | 2026-11-29 | The local .env file lacked the insight thresholds and Google keys listed in .env.example | Health check | [To be decided] | Medium | 2026-11-29 | Resolved | Added threshold defaults and empty Google keys; real credentials remain with the owner |
| I-009 | 2026-11-29 | Composer reported five security advisories in three Symfony packages | Dependency audit | [To be decided] | High | 2026-11-29 | Resolved | Updated the affected packages and their dependencies; the audit is clean |
| I-010 | 2026-11-29 | PHP 8.5 had the zip extension disabled, blocking zip-based package downloads | Composer update | [To be decided] | Medium | 2026-11-29 | Resolved | Enabled extension=zip in the PHP 8.5 php.ini |
| I-011 | 2026-11-29 | Outside Laragon terminals, the system PATH still resolves php to 8.3.37 | Health check | [To be decided] | Medium | When administrator access is available | Open | Prepend PHP 8.5 to the machine PATH or use the Laragon terminal |
| I-012 | 2026-11-29 | Apache cannot load mod_rewrite.so because Windows application control blocks it | Apache test | [To be decided] | High | When the policy owner is available | Open | Ask the machine policy owner to allow the Laragon Apache modules, or use an approved web server |

No secret values or real keys are recorded in this log.

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate issue log | To be decided |
| 1.1 | 2026-11-29 | Recorded and resolved the local PHP, MySQL, and environment configuration issues | To be decided |
| 1.2 | 2026-11-29 | Recorded the dependency advisories and the disabled zip extension as resolved | To be decided |
| 1.3 | 2026-11-29 | Recorded the two machine-level limits that need an administrator or policy owner | To be decided |
