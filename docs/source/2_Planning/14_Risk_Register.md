---
title: Risk Register
project: MoneyMate
author: To be decided
version: 1.4
date: 2026-11-29
status: Draft
---
# Purpose

This register lists the main risks for MoneyMate in rank order. The top ten risks are reviewed every week. It was checked after the scheduled commands, account deletion, and export details were verified. The local runtime risk was updated after PHP and MySQL were repaired. Dependency advisories were cleared and the risk of future advisories was recorded.

# Prioritized Risks

| Rank | Risk | Root Cause | Warning Signs | Probability | Impact | Response Strategy | Owner | Status |
|---|---|---|---|---|---|---|---|---|
| 1 | Team and deadline are not confirmed | Charter is still a draft | No sign-off on the charter | High | High | Obtain confirmation before task T1 closes | [To be decided] | Open |
| 2 | Budget is not approved | Cost figures are estimates | Sponsor has not signed the charter | High | High | Present the Business Case and request approval | [To be decided] | Open |
| 3 | Google sign-in and sync cannot be tested | Credentials are absent from the example environment file | OAuth callback errors | High | Medium | Supply credentials and test both flows | [To be decided] | Open |
| 4 | Users see another user's records | A query or policy omits the user filter | A test shows cross-user access | Low | High | Keep policy tests in the suite and review new queries | [To be decided] | Open |
| 5 | Reports give wrong totals | Date or type filters are applied incorrectly | Totals differ from the transaction list | Medium | High | Add report test cases and compare with manual totals | [To be decided] | Open |
| 6 | Recurring entries post twice | The next run date is not updated after posting | Duplicate transactions appear | Medium | Medium | Test repeated runs and check the last run date | [To be decided] | Open |
| 7 | Local runtime is misconfigured or lost | PHP version or MySQL service is not selected or running | Artisan fails or the database connection is refused | Medium | Medium | Keep PHP 8.5 selected in Laragon, start MySQL before work, and export a copy before handover | [To be decided] | Mitigated |
| 8 | Users do not adopt MoneyMate | No guidance for student users | Low login count after release | Medium | Medium | Provide a short usage guide and collect feedback | [To be decided] | Open |
| 9 | Queue worker is not running | Database-backed queue needs a worker | Weekly summary email is not sent | Medium | Medium | Confirm the worker before testing the summary | [To be decided] | Open |
| 10 | Public hosting is expected but not planned | No hosting decision in the project files | Request for an external address | Low | Medium | Confirm the hosting decision with the sponsor | [To be decided] | Open |
| 11 | Unpatched dependency advisories reach production | Transitive packages are not reviewed | Composer audit reports advisories | Low | High | Run composer audit after updates and patch affected packages | [To be decided] | Mitigated |
| 12 | Web server or system PHP is blocked outside approved settings | Machine PATH or application-control policy blocks the selected runtime | php shows 8.3 outside Laragon terminals, or Apache fails to start | Medium | High | Use the Laragon terminal and ask the machine policy owner to allow the web server modules or change the machine PATH with administrator rights | [To be decided] | Open |

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate risk register | To be decided |
| 1.1 | 2026-11-22 | Reviewed risks against the verified feature set; no new risk recorded | To be decided |
| 1.2 | 2026-11-29 | Updated the local runtime risk after PHP and MySQL were repaired | To be decided |
| 1.3 | 2026-11-29 | Recorded the dependency advisory risk after the packages were patched | To be decided |
| 1.4 | 2026-11-29 | Recorded the machine PATH and web server policy limits | To be decided |
