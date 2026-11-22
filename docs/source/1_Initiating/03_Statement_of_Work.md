---
title: Statement of Work
project: MoneyMate
author: To be decided
version: 1.0
date: 2026-11-22
status: Draft
---
# Business Need

Students need a clear view of their income, expenses, budgets, and savings. Notes and spreadsheets do not give automatic totals or warnings.

MoneyMate answers this need with one web application. The application stores records per user and presents them on a dashboard and in reports.

# Product or Service Description

MoneyMate is a server-rendered Laravel web application. It runs locally on Laragon with a MySQL database named moneymate. The local address is http://moneymate.localhost.

The application uses Blade templates, vanilla JavaScript, Tailwind CSS, and Chart.js. It provides authentication, profile settings, transactions, categories, budgets, reports, recurring transactions, savings goals, notifications, and Google integration.

# Summary of Requirements and Characteristics

1. A user can register, log in, log out, and reset a password.
2. A user can sign in with Google, disconnect Google access, and sync transactions to Google Calendar.
3. A user can record income and expenses with an amount, currency, date, category, and description.
4. A user can edit, delete, and filter transactions by category and type.
5. A user can create, edit, and delete categories and monthly budgets.
6. A user can view a dashboard with charts and insights for the selected month.
7. A user can view reports and export transaction data.
8. A user can create, edit, and delete recurring transactions and savings goals, and add contributions to a goal.
9. A user can view notifications and mark one or all as read.
10. A user can change profile details, password, currency, country, date format, timezone, weekly summary, and opening balance.
11. Each user can see only their own records. System categories are shared and are not owned by one user.

# Alignment with Strategic Goals

MoneyMate supports the goal of improving student money habits. It also supports practical learning of web development and testing.

The course or organization goals are [To be decided]. The sponsor is [To be decided].

# Assumptions

- The confirmed deadline is [To be decided].
- The team members and roles are [To be decided].
- The budget is an estimate and needs sponsor approval: [To be decided].
- Google OAuth credentials will be supplied before Google features are used: [To be decided].
- Users access the application on the local Laragon environment unless hosting is approved: [To be decided].

# Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-11-22 | First draft of the MoneyMate statement of work | To be decided |
