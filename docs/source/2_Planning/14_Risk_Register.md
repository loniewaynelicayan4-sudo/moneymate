---
title: Risk Register
project: MoneyMate
author: To be decided
version: 1.1
date: 2026-11-22
status: Draft
---
# Purpose

This register lists the main risks for MoneyMate in rank order. The top ten risks are reviewed every week. It was checked after the scheduled commands, account deletion, and export details were verified; no new risk was recorded.

# Prioritized Risks

| Rank | Risk | Root Cause | Warning Signs | Probability | Impact | Response Strategy | Owner | Status |
|---|---|---|---|---|---|---|---|---|
| 1 | Team and deadline are not confirmed | Charter is still a draft | No sign-off on the charter | High | High | Obtain confirmation before task T1 closes | [To be decided] | Open |
| 2 | Budget is not approved | Cost figures are estimates | Sponsor has not signed the charter | High | High | Present the Business Case and request approval | [To be decided] | Open |
| 3 | Google sign-in and sync cannot be tested | Credentials are absent from the example environment file | OAuth callback errors | High | Medium | Supply credentials and test both flows | [To be decided] | Open |
| 4 | Users see another user's records | A query or policy omits the user filter | A test shows cross-user access | Low | High | Keep policy tests in the suite and review new queries | [To be decided] | Open |
| 5 | Reports give wrong totals | Date or type filters are applied incorrectly | Totals differ from the transaction list | Medium | High | Add report test cases and compare with manual totals | [To be decided] | Open |
| 6 | Recurring entries post twice | The next run date is not updated after posting | Duplicate transactions appear | Medium | Medium | Test repeated runs and check the last run date | [To be decided] | Open |
| 7 | Local environment is lost | No backup of the MySQL database | Database cannot be opened | Medium | Medium | Keep migrations current and export a copy before handover | [To be decided] | Open |
| 8 | Users do not adopt MoneyMate | No guidance for student users | Low login count after release | Medium | Medium | Provide a short usage guide and collect feedback | [To be decided] | Open |
| 9 | Queue worker is not running | Database-backed queue needs a worker | Weekly summary email is not sent | Medium | Medium | Confirm the worker before testing the summary | [To be decided] | Open |
| 10 | Public hosting is expected but not planned | No hosting decision in the project files | Request for an external address | Low | Medium | Confirm the hosting decision with the sponsor | [To be decided] | Open |

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate risk register | To be decided |
| 1.1 | 2026-11-22 | Reviewed risks against the verified feature set; no new risk recorded | To be decided |
