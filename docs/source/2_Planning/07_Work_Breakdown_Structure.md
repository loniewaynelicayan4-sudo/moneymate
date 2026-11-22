---
title: Work Breakdown Structure
project: MoneyMate
author: To be decided
version: 1.1
date: 2026-11-22
status: Draft
---
# Purpose

The Work Breakdown Structure divides MoneyMate into manageable work packages. Each package has an owner, a deliverable, and a due date.

Package 3.4 includes the three scheduled Artisan commands confirmed in routes/console.php: daily budget insights at 07:00, hourly posting of due recurring transactions, and weekly summaries every Monday at 08:00 in the Asia/Manila timezone.

# WBS

- 1 Initiating
  - 1.1 Prepare the Business Case
  - 1.2 Select the project and write the Statement of Work
  - 1.3 Approve the Project Charter and list stakeholders
  - 1.4 Hold the kickoff meeting
- 2 Planning
  - 2.1 Prepare the Team Contract and Project Management Plan
  - 2.2 Collect requirements and write the Scope Statement
  - 2.3 Set up the local environment and design the database
  - 2.4 Build the WBS, Schedule, and Cost Estimate
  - 2.5 Plan quality, resources, communications, risks, and tests
  - 2.6 Set up change control
- 3 Executing
  - 3.1 Build authentication, profile, and settings
  - 3.2 Build transactions, categories, budgets, recurring transactions, savings goals, and notifications
  - 3.3 Build the dashboard, reports, and exports
  - 3.4 Build insights, warnings, and the weekly summary
  - 3.5 Build Google sign-in and Google Calendar sync
  - 3.6 Apply validation and user data isolation
- 4 Monitoring and Controlling
  - 4.1 Track progress and record issues
  - 4.2 Run tests and record results
  - 4.3 Control changes and report earned value
  - 4.4 Review phase exits
- 5 Closing
  - 5.1 Hand over the application and gain acceptance
  - 5.2 Write the Final Project Report and Lessons Learned
  - 5.3 Complete closure and review results

# WBS Dictionary

| WBS ID | Work Package | Description | Owner | Deliverable | Due Date |
|---|---|---|---|---|---|
| 1.1 | Business Case | Compare options and confirm the financial case | [To be decided] | Business Case | 2026-11-24 |
| 1.2 | Project selection | Score options and describe the product | [To be decided] | Project Selection, Statement of Work | 2026-11-26 |
| 1.3 | Charter | Confirm objectives, budget, roles, and stakeholders | [To be decided] | Project Charter, Stakeholder Register | 2026-11-27 |
| 1.4 | Kickoff | Confirm the plan with the team and sponsor | [To be decided] | Kickoff Meeting | 2026-11-30 |
| 2.1 | Management plans | Agree team rules and management approach | [To be decided] | Team Contract, Project Management Plan | 2026-11-30 |
| 2.2 | Requirements and scope | List requirements and the product boundary | [To be decided] | Requirements Document, Scope Statement | 2026-12-01 |
| 2.3 | Environment and data | Confirm Laragon, MySQL, and table design | [To be decided] | Technical Design Document | 2026-12-07 |
| 2.4 | Plans and baseline | Prepare WBS, schedule, and budget | [To be decided] | WBS, Schedule, Cost Estimate | 2026-12-04 |
| 2.5 | Support plans | Plan quality, staff, communication, risks, and tests | [To be decided] | Planning documents | 2026-12-07 |
| 2.6 | Change control | Define the change process and board | [To be decided] | Change Control Plan | 2026-12-07 |
| 3.1 | User features | Build login, profile, and settings screens | [To be decided] | User screens | 2026-12-11 |
| 3.2 | Money features | Build transactions, categories, budgets, recurring items, goals, and notices | [To be decided] | Working features | 2026-12-24 |
| 3.3 | Views and reports | Build dashboard charts, reports, and export | [To be decided] | Dashboard and reports | 2026-12-22 |
| 3.4 | Insights and email | Build warnings, insight notices, and weekly summary | [To be decided] | Notification flows | 2026-12-26 |
| 3.5 | Google integration | Build sign-in, disconnect, and calendar sync | [To be decided] | Google flows | 2026-12-28 |
| 3.6 | Protection | Apply form requests, policies, and throttling | [To be decided] | Security checks | 2026-12-28 |
| 4.1 | Tracking | Record weekly progress and issues | [To be decided] | Progress Reports, Issue Log | 2026-12-30 |
| 4.2 | Testing | Run feature and unit tests | [To be decided] | Test Report | 2026-12-30 |
| 4.3 | Control | Record changes and earned value | [To be decided] | Change Log, Earned Value Report | 2026-12-30 |
| 4.4 | Phase review | Confirm each phase can close | [To be decided] | Phase Exit Review | 2026-12-30 |
| 5.1 | Handover | Demonstrate the application and gain acceptance | [To be decided] | Client Acceptance Form | 2026-12-31 |
| 5.2 | Final report | Summarise results and lessons | [To be decided] | Final Project Report, Lessons Learned | 2026-12-31 |
| 5.3 | Closure | Close documents and plan support | [To be decided] | Final Presentation Outline | 2026-12-31 |

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate work breakdown structure | To be decided |
| 1.1 | 2026-11-22 | Reviewed work packages against the verified feature set; no new package needed | To be decided |
