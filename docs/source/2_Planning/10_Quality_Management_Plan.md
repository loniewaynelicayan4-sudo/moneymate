---
title: Quality Management Plan
project: MoneyMate
author: To be decided
version: 1.0
date: 2026-11-22
status: Draft
---
# Quality Standards and Goals

The goal is a working application that protects user data and is easy to check. Quality follows the project rules in AGENTS.md and the coding style applied by Laravel Pint.

The team aims to pass all feature tests before handover. The reviewer is [To be decided].

# Quality Metrics

| Metric | Target | How Measured |
|---|---|---|
| Feature tests passing | 100 percent | PHPUnit test run |
| User data isolation | No user sees another user's records | Policy checks in feature tests |
| Input validation | All saved form input passes a form request | Code review of app/Http/Requests |
| Build success | No warning from the document builder | build_all.py output |
| Defects open at handover | Zero high-priority defects | Issue Log |

# Quality Checklists

- Every new route has a named route and the right middleware.
- Every form uses a form request with validation rules.
- Every user-owned model is covered by a policy.
- Every money field uses a decimal column with two places.
- Every view uses shared Blade components where possible.
- Every completed feature has a feature test.

# Quality Assurance Activities

| Activity | Who | How Often |
|---|---|---|
| Review code against the checklist | Backend and frontend developers | Before each merge |
| Run the full test suite | Tester/QA | Every Friday |
| Check document consistency | Project manager | Before each build |
| Check the built Word documents | Project manager | After each build |

# Quality Control Activities

The tester records each failed test in the Issue Log. The owner fixes the defect and adds or updates a test case. The tester reruns the test before closing the issue.

The project manager checks that the Charter, Scope Statement, Schedule, and Cost Estimate use the same dates, team names, features, and budget.

# Process Improvement

At each phase exit, the team records one improvement to apply to the next phase. Items that affect the product go into the Issue Log. Items that affect the process go into the Lessons Learned Report.

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate quality management plan | To be decided |
