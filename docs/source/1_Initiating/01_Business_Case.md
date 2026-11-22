---
title: Business Case
project: MoneyMate
author: To be decided
version: 1.0
date: 2026-11-22
status: Draft
---
# Introduction and Background

MoneyMate is a web application that helps students record income and expenses, set budgets, and track savings goals. The team built it as a Laravel application for local use at http://moneymate.localhost.

This business case explains why the project is worth doing. It compares the options, estimates the money needed, and sets out the expected benefits.

# Business Objective

The objective is to give students one place to manage personal money. Students will be able to record transactions, see where their money goes, and work toward a savings target.

A second objective is to reduce manual work. The application posts recurring transactions, sends warnings, and prepares a weekly summary.

# Current Situation and Problem or Opportunity

Students often track money in scattered notes or spreadsheets. Those methods make it hard to see total spending by category or by month.

No single record also means that warnings arrive late. A student may exceed a budget before noticing the problem. MoneyMate brings the records together and raises warnings from the saved data.

# Critical Assumptions and Constraints

The confirmed deadline is [To be decided]. The project manager and team members are [To be decided].

The money figures below are planning assumptions. The sponsor must confirm them: [To be decided]. No purchase or outsourced work was found in the project files.

The application runs locally on Laragon with MySQL. Google OAuth credentials are not present in the example environment file, so Google sign-in needs configuration before use: [To be decided].

# Analysis of Options and Recommendation

| Option | Description | Advantages | Disadvantages |
|---|---|---|---|
| Build MoneyMate | Build a Laravel web application with transactions, budgets, reports, goals, and warnings. | One record for all money data. Warnings and reports are automatic. The team can change the features later. | Needs development time and testing. Needs a database and a local server. |
| Use a spreadsheet | Keep a shared spreadsheet for income and expenses. | No development time. No server needed. | No automatic warnings. Manual summaries take time. Easy to make entry errors. |
| Do nothing | Keep the current habits without a shared tool. | No cost and no effort. | The problem stays unsolved. Students keep losing visibility of their spending. |

The team recommends building MoneyMate. It gives the greatest long-term benefit and fits the skills already used in the project.

# Preliminary Project Requirements

- Students can register, log in, reset a password, and edit a profile.
- Students can record, edit, delete, and filter income and expense transactions.
- Students can create categories and set a monthly budget for each category.
- Students can view a dashboard and reports, and export transaction data.
- Students can define recurring transactions and savings goals with contributions.
- The system can raise budget, balance, and savings warnings and send a weekly summary.
- Students can link a Google account and sync transactions to Google Calendar.

# Budget Estimate and Financial Analysis

Cost assumptions use a rate of PHP 150 per hour. Hours are estimates for the planned work. The sponsor must approve the rate and the hours: [To be decided].

| Item | Hours or Quantity | Rate | Cost |
|---|---|---|---|
| Project management and coordination | 40 hours | PHP 150 per hour | PHP 6,000 |
| Backend development | 120 hours | PHP 150 per hour | PHP 18,000 |
| Frontend development and design | 60 hours | PHP 150 per hour | PHP 9,000 |
| Testing and quality assurance | 40 hours | PHP 150 per hour | PHP 6,000 |
| Configuration and deployment support | 1 lot | PHP 1,000 per lot | PHP 1,000 |
| Total | | | PHP 40,000 |

Benefit assumptions use 25 active student users from Year 1. Each user is expected to save PHP 400 more per month than before. The annual benefit is therefore 25 multiplied by PHP 400 and by 12 months, or PHP 120,000. These figures are estimates and need confirmation: [To be decided].

Operating cost is assumed at PHP 8,000 per year from Year 1. The discount rate is 8 percent.

Discount rate: 8%

| Item | Year 0 | Year 1 | Year 2 | Year 3 | Total |
|---|---|---|---|---|---|
| Costs | 40,000 | 8,000 | 8,000 | 8,000 | 64,000 |
| Discount factor | 1.00 | 0.93 | 0.86 | 0.79 | | 
| Discounted costs | 40,000 | 7,407 | 6,859 | 6,351 | 60,617 |
| Benefits | 0 | 120,000 | 120,000 | 120,000 | 360,000 |
| Discounted benefits | 0 | 111,111 | 102,881 | 95,260 | 309,252 |
| Discounted benefits minus costs | (40,000) | 103,704 | 96,022 | 88,909 | 248,635 |
| Cumulative benefits minus costs | (40,000) | 63,704 | 159,726 | 248,635 |  |

- Net present value (NPV): PHP 248,635
- Return on investment (ROI): 410%
- Payback: Year 1

All amounts in the table are in Philippine pesos. The positive net present value supports the recommendation to build MoneyMate.

![Figure 1. Payback chart for MoneyMate](../assets/payback.png)

# Schedule Estimate

The plan starts on 2026-11-22 and finishes on 2026-12-31. These dates are a provisional plan because the confirmed deadline is [To be decided]. The detailed task list is in the Project Schedule.

# Potential Risks

| Risk | Effect | Response |
|---|---|---|
| Team and deadline are not confirmed | The plan cannot be approved | Confirm both before the kickoff meeting |
| Google credentials are not configured | Google sign-in and calendar sync cannot be used | Configure credentials and test both flows |
| Benefits are only estimates | The business case may overstate value | Confirm user numbers and savings after release |
| Local-only environment | No access from other devices | Decide the hosting approach: [To be decided] |

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate business case | To be decided |
