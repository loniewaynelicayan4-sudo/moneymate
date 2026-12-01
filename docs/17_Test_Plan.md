---
title: "Test Plan"
subtitle: "MoneyMate"
author: "MoneyMate Project Team"
date: "2026-12-01"
doc-id: "MM-17"
version: "1.0"
status: "Final"
---

## 1. Purpose

This plan defines how MoneyMate is tested, what test data is used, the acceptance criteria for each feature in the Done list, and how defects are recorded and retested. It is the working reference for John Kieth Fetiluna and the team.

## 2. Scope

Testing covers every feature delivered in the Done list of the Trello board, the validation rules, data isolation, reports and CSV export, scheduled commands, and the optional Google integration. It does not cover public hosting, native mobile clients, or bank feeds.

## 3. Test Approach

### 3.1 Levels

| Level | Purpose | Owner |
|---|---|---|
| Unit | Model rules and scopes | Shem Casul |
| Feature | HTTP flows through controllers, requests, and policies | Shem Casul / John Kieth Fetiluna |
| System | End-to-end screens, charts, export, and mail | John Kieth Fetiluna |
| Acceptance | Student scenarios and sign-off | Lonie Wayne Licayan / Joie Velasco |
| Regression | Rerun after every fix | John Kieth Fetiluna |

### 3.2 Types

- **Functional** — the feature does what the requirement says.
- **Validation** — bad input is rejected with a clear message.
- **Boundary** — zero, minimum, maximum, and just-over-limit values.
- **Authorisation** — a user cannot reach another user's data.
- **Usability** — a first-time user can complete the task.
- **Integration** — Google, mail, and scheduled commands.

## 4. Test Environment

| Item | Value |
|---|---|
| Application | `http://moneymate.localhost` (or `http://127.0.0.1:8000` when served directly) |
| PHP | 8.4.1+ (installed 8.5) |
| Framework | Laravel 13.43.0 |
| Database | MySQL through Laragon |
| Timezone | Asia/Manila |
| Browser | Current Chrome or Edge |
| Mail | Local mail catcher |
| Test runner | PHPUnit (`php artisan test`) |

## 5. Test Data

| Data set | Values |
|---|---|
| Users | `student.one@example.test`, `student.two@example.test` |
| Income | Allowance PHP 5,000.00; Salary PHP 12,000.00 |
| Expenses | Food PHP 250.50; Transport PHP 120.00; Books PHP 1,850.00 |
| Budget | Food PHP 2,000.00 for November 2026 |
| Savings goal | Laptop, target PHP 25,000.00, contribution PHP 2,000.00 |
| Large transaction | PHP 5,000.00 or more |
| Low balance | Below PHP 1,000.00 |
| Dates | 2026-11-01 to 2026-11-30; invalid `2026-02-30` |

All test data is fictional. No real personal or financial data is used.

## 6. Entry and Exit Criteria

**Entry:** the build runs, migrations are applied, the tester can sign in, and the feature is present on the board.

**Exit:** every high-priority test passes, no high or critical defect is open, the CSV and report totals match, data isolation passes, and the tester has recorded evidence.

## 7. Test Case Table

| ID | Feature | Steps | Test data | Expected result |
|---|---|---|---|---|
| TC-01 | Settings page | Sign in; open Settings; change currency, country, date format, timezone, weekly summary, and opening balance; save; reload | Currency `PHP`, country `PH`, format `MMM DD, YYYY`, timezone `Asia/Manila`, weekly summary on, opening balance `1,000.00` | Values save and persist after reload; reports and dates use the saved settings |
| TC-02 | User profile page | Sign in; open Profile; update name and email; save; change password; sign out and back in | Name `Maria Santos`, email `maria@example.test`, new password `Str0ngPass!` | Profile updates; the new password works and the old one fails |
| TC-03 | Log in | Open Login; enter valid credentials; submit; repeat with a wrong password | `student.one@example.test` / correct password; wrong password | Valid login reaches the dashboard; wrong password shows an error and no session |
| TC-04 | Create account | Open Register; enter name, email, password, confirmation; submit; repeat with an existing email | `student.two@example.test`, password `Str0ngPass!`; duplicate email | New account is created and signed in; duplicate email is rejected |
| TC-05 | Expense summary | Sign in; record expenses for the month; open the dashboard | Food 250.50, Transport 120.00, Books 1,850.00 | Summary shows 2,220.50 and matches the transaction list |
| TC-06 | Transaction categories | Open the category list; confirm default categories; use a category in a transaction | `Food`, `Transport`, `Allowance`, `Salary` | Default categories are available and appear in the transaction form and reports |
| TC-07 | Expense chart | Record expenses in two or more categories; open the chart | Food 250.50, Transport 120.00 | Chart shows each category with the correct amount and total |
| TC-08 | Input validation — required fields | Submit the transaction form with empty amount, type, category, and date | Empty fields | Each required field shows a message; nothing is saved |
| TC-09 | Input validation — amount format | Enter letters and symbols in amount | `abc`, `12a`, `1,2.3`, `$50` | Amount is rejected with a clear message |
| TC-10 | Input validation — amount range | Enter zero, negative, and an unusually large amount | `0`, `-100`, `9999999999` | Zero and negative are rejected; an oversized amount is rejected or warned per the rule |
| TC-11 | Transaction history display | Record three transactions; open Transactions | Income 5,000.00; expenses 250.50 and 120.00 | All three appear with date, type, category, description, and amount |
| TC-12 | Balance calculation | Record income 5,000.00 and expenses 250.50 and 120.00 including opening balance 1,000.00 | Opening 1,000.00; +5,000.00; −250.50; −120.00 | Balance shows 5,629.50 |
| TC-13 | Expense recording | Add an expense with amount, category, date, description; save | 250.50, Food, 2026-11-05, `Lunch` | Expense is saved, appears in history, and reduces the balance |
| TC-14 | Income recording | Add income with amount, category, date, description; save | 5,000.00, Allowance, 2026-11-01, `Monthly allowance` | Income is saved, appears in history, and increases the balance |
| TC-15 | Check balance calculations | Recalculate the month from the transaction list; compare with the displayed balance | Opening 1,000.00; +5,000.00; −250.50; −120.00 | Displayed balance equals the manual total (5,629.50) |
| TC-16 | Transaction form | Open Add Transaction; confirm fields, defaults, and controls | Date today, type Expense, category Food | Form shows amount, type, category, date, and description; Save and Cancel work |
| TC-17 | P1 income recording | Record income through the P1 flow; confirm the dashboard total | 12,000.00, Salary, 2026-11-01 | Income is recorded and the dashboard income total increases by 12,000.00 |
| TC-18 | P1 expense recording | Record an expense through the P1 flow; confirm the dashboard total | 1,850.00, Books, 2026-11-10 | Expense is recorded and the dashboard expense total increases by 1,850.00 |
| TC-19 | Automatic balance calculation | Add a transaction and return to the dashboard without refreshing manually | Income 5,000.00 | Balance updates automatically to include the new transaction |
| TC-20 | P1 transaction history | Open the history after several entries; check order and values | Three transactions across two dates | History lists newest first with correct values |
| TC-21 | Dashboard design | Sign in and open the dashboard | Month November 2026 | Dashboard shows income, expenses, balance, and recent activity without layout errors |
| TC-22 | Reports and charts | Open Reports; select a month; compare chart, totals, and transaction list | November 2026 data | Report totals and chart values match the transaction list |
| TC-23 | Monthly budgets per category | Create a budget for Food for November 2026; add expenses; view the budget | Budget 2,000.00; spent 2,220.50 | Budget shows limit 2,000.00, spent 2,220.50, remaining −220.50, and an over-limit warning |
| TC-24 | Savings goals with contributions | Create a goal; add a contribution; check progress and completion | Laptop, target 25,000.00, contribution 2,000.00 | Progress shows 8%; completing the target marks the goal complete |
| TC-25 | Recurring transactions | Create a monthly rule; run `recurring:post-due`; check the transaction and next run date | 500.00, monthly, next run 2026-11-01 | One transaction is posted, a notice is created, and the next run advances one month |
| TC-26 | Notification center and alerts | Trigger a large transaction and a low balance; open Notifications; mark one and all as read | Transaction 5,000.00; balance below 1,000.00 | One alert per event; read state changes for the signed-in user only |
| TC-27 | Custom categories management | Create, edit, and delete a personal category; confirm a system category cannot be edited | `Scholarship` (income), `Gym` (expense) | Personal category changes persist; system categories are protected |
| TC-28 | Edit, delete, search, and filter transactions | Edit a transaction; delete another; search by text; filter by type and date | Edit 250.50 to 300.00; search `Lunch`; filter Expense | Edit and delete work; search and filters return the correct rows |
| TC-29 | Forgot and reset password | Request a reset; open the link; set a new password; try the link again | `student.one@example.test`; new password `N3wPass!` | Reset succeeds once; the reused link is rejected |
| TC-30 | Google connection and Calendar sync | Connect Google; sync a transaction; disconnect; confirm access is removed | Test Google account | Account links to the signed-in user; one event per transaction; disconnect removes access |
| TC-31 | Weekly summary email | Enable weekly summary; run `reports:send-weekly-summaries`; open the mail | Previous week's data | Mail lists the week's income, expenses, balance, and count; only opted-in users receive it |
| TC-32 | Validation — empty required fields | Submit each form with required fields empty | Empty name, email, amount, category, date | Each form shows field-level messages and saves nothing |
| TC-33 | Validation — letters and symbols in amount | Enter alphabetic and symbolic values | `abc`, `12a`, `1,2.3`, `$50` | Amount is rejected |
| TC-34 | Validation — zero, negative, oversized | Enter boundary and invalid amounts | `0`, `-1`, `9999999999` | Zero and negative rejected; oversized rejected or flagged |
| TC-35 | Validation — missing or invalid category | Submit without a category and with an unknown category id | No category; id 999999 | Submission is rejected with a clear message |
| TC-36 | Validation — invalid dates | Enter an impossible date and a far-future date | `2026-02-30`, `2099-12-31` | Impossible date rejected; far-future date rejected or warned |
| TC-37 | Validation — error messages | Trigger each validation error and read the message | Bad input from TC-32 to TC-36 | Messages are clear, specific, and next to the field |
| TC-38 | Data isolation | Sign in as student one; attempt to open student two's transaction, budget, and goal by URL id | ids owned by student two | Requests return 404 or denied; no data is shown or changed |
| TC-39 | CSV export | Open Reports; export; open the file | November 2026 data | CSV contains date, type, category, description, amount, and currency; totals match |
| TC-40 | Scheduled insights | Run `insights:generate-budget-insights`; open Notifications | An over-limit budget | One insight per key; no duplicate on a second run |

## 8. Traceability to the Done List

| Done card | Test cases |
|---|---|
| P1 Setting page | TC-01 |
| P1 User Profile Page | TC-02 |
| P1 Log in | TC-03 |
| P1 Create account | TC-04 |
| P2 Expense summary | TC-05, TC-22 |
| P2 Transaction categories | TC-06, TC-27 |
| P3 Expense chart | TC-07, TC-22 |
| Input validation implementation | TC-08, TC-09, TC-10, TC-32 to TC-37 |
| Transaction history display | TC-11, TC-21 |
| Balance calculation logic | TC-12, TC-15, TC-19 |
| Expense recording implementation | TC-13, TC-18 |
| Income recording implementation | TC-14, TC-17 |
| Check balance calculations | TC-15, TC-19 |
| P1 Transaction form | TC-16 |
| P1 Income recording | TC-17 |
| P1 Expense recording | TC-18 |
| P1 Automatic balance calculation | TC-19 |
| P1 Transaction history | TC-20 |
| P1 Dashboard design | TC-21 |
| P1 Reports & Charts Implementation | TC-22, TC-39 |
| P2 Monthly budgets per category | TC-23, TC-40 |
| P2 Savings goals with contributions | TC-24 |
| P3 Recurring transactions | TC-25 |
| P2 Notification center and alerts | TC-26 |
| P2 Custom categories management | TC-27 |
| P1 Edit and delete transactions, search and filter | TC-28 |
| P2 Forgot and reset password | TC-29 |
| P3 Google account connection and Calendar sync | TC-30 |
| P3 Weekly summary email | TC-31 |

## 9. Defect Management

### 9.1 Recording a defect

A defect is recorded on the **Document bugs** card with:

1. A short title.
2. The affected screen or feature.
3. Steps to reproduce.
4. Expected result.
5. Actual result.
6. Severity: Critical, High, Medium, Low.
7. Evidence: a screenshot for UI issues, or a request/response or log excerpt for data issues.

### 9.2 Current defect status at 2026-12-01

The **Document bugs** card holds ten comments. Five are marked fixed. The remaining items and their status are recorded below. No backend or data defect is evidenced by the open comments; they are front-end presentation and click-target issues.

| Ref | Comment | Issue | Status | Type |
|---|---|---|---|---|
| DB-01 | Image 6 / New Bugs | The full "Customer Name / Student account" field box should be clickable, not only the text label | Open — Not Fixed | UI interaction |
| DB-02 | Image 5 | Screenshot of the Customer Name click behaviour | Open — screenshot only; superseded by the fixed item in the same thread | UI interaction |
| DB-03 | Images 1 and 2 | "Your money, in the details" text background or contrast | Open — screenshot only; the described fix is marked Fixed | UI styling |
| DB-04 | Image 3 | "CN" label in the drawer is nudged left | Open — screenshot only; the fix is marked Removed/Fixed | UI layout |
| DB-05 | Images 4 and 5 | Avatar text changes from "CN" to "CS" after saving | Open — screenshot only; the fix is marked Fixed | UI display |

**Recommendation:** close DB-02 to DB-05 as duplicates of fixes already recorded in the same card, and fix and retest DB-01 before handover. No backend/data defect is confirmed; the data-heavy areas (balance, budgets, recurring posting, isolation) should still be covered by TC-12, TC-15, TC-19, TC-23, TC-25, and TC-38.

## 10. Test Schedule

| Activity | Date | Owner |
|---|---|---|
| Functional testing for MVP features | 2026-12-03 | John Kieth Fetiluna |
| Check input validation | 2026-12-03 | John Kieth Fetiluna |
| Document bugs | 2026-12-04 | John Kieth Fetiluna |
| Fix defects | 2026-12-05 | Thomas Bandoy / John Kieth Fetiluna |
| Retest fixes | 2026-12-06 | John Kieth Fetiluna |
| Regression before handover | 2026-12-30 | John Kieth Fetiluna |

## 11. Roles

| Role | Name | Responsibility |
|---|---|---|
| Test owner | John Kieth Fetiluna | Cases, execution, evidence, retest |
| Backend support | Shem Casul | Data, security, and command defects |
| UI support | Thomas Bandoy | Layout, click-target, and styling defects |
| Acceptance | Lonie Wayne Licayan / Joie Velasco | UAT scenarios and sign-off |

## 12. Reporting

The tester reports pass, fail, and blocked counts at each checkpoint. Failures become defect records. The status report (MM-19) summarises test progress. The closure report (MM-29) records final results.

## Revision History

| Version | Date | Description | Author |
|---|---|---|---|
| 1.0 | 2026-12-01 | Test plan completed with 40 cases, Done-list traceability, and current defect status | John Kieth Fetiluna |
