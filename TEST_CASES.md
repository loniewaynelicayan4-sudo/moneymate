# MoneyMate — Manual Test Case Suite

| Field | Value |
| --- | --- |
| Document | Manual functional / regression test cases |
| Version | 1.0 |
| Date | 2026-12-11 |
| Application | MoneyMate (Laravel 13, PHP 8.5 local / 8.4.27 on InfinityFree) |
| Scope | Every route in `routes/web.php` plus the three scheduled console commands |
| Author | QA derived from source (`app/Http/Controllers`, `app/Http/Requests`, `app/Models`, `routes/console.php`) |

---

## 1. How to use this document

- Every case has an ID (`TC-<MODULE>-<nn>`), a priority, condensed steps and the exact expected result.
- **Priorities:** `P0` = blocks release (money math, auth, data loss, isolation); `P1` = important feature behaviour; `P2` = polish, edge cases, copy.
- Record results in §18. A case is only "Pass" when the **whole** expected result matches — partial matches are "Fail" with a note.
- Message strings quoted in *italics* are the exact strings the app renders; if the wording differs, that is a `P2` fail (copy regression).
- Do not skip the negative cases: most of this app's risk is in validation, per-user scoping and money rounding.

### 1.1 Test levels covered

| Level | Covered here | Also automated |
| --- | --- | --- |
| Functional UI flows | Yes | Partly (`tests/Feature`) |
| Validation / negative input | Yes | Partly |
| Cross-user authorization (IDOR) | Yes | Partly |
| Money arithmetic & rounding | Yes | Partly |
| CSV export content | Yes | Yes (`ReportTest`) |
| Scheduled jobs (console) | Yes | Yes (`RecurringTransactionTest`, `InsightTest`, `WeeklySummaryTest`) |
| Google OAuth / Calendar | Yes, with fakes or a real test client | Yes, with `Http::fake` (`GoogleAuthTest`, `GoogleCalendarSyncTest`) |
| Real email delivery | Manual only (`MAIL_MAILER=log` locally) | No |

---

## 2. Environment and prerequisites

| # | Requirement | Notes |
| --- | --- | --- |
| E1 | Local PHP 8.5 + Composer dependencies installed | `vendor/` present, `php artisan --version` works |
| E2 | MySQL database `moneymate` exists and is migrated | `php artisan migrate:fresh --seed` |
| E3 | Front-end assets built or dev server running | `npm run dev` (or `npm run build`) |
| E4 | Server running | `MoneyMate.cmd` → `http://127.0.0.1:8124` |
| E5 | `.env` mail driver | `MAIL_MAILER=log` — emails land in `storage/logs/laravel.log` |
| E6 | Alert thresholds | `LARGE_TRANSACTION_AMOUNT=5000`, `LOW_BALANCE_THRESHOLD=1000` (defaults, see `config/notifications.php`) |
| E7 | Session/cache driver | Local uses `database`; InfinityFree uses `file` — re-test TC-AUTH-09 and TC-NOT-03 on InfinityFree |
| E8 | Timezone | App/user timezone `Asia/Manila`; "today" in tests means the business date in that zone |

**Reset between major modules:** `php artisan migrate:fresh --seed` (destroys data — local only).

---

## 3. Test data

Create through the UI so registration, settings defaults and seeding paths are exercised.

| Fixture | Value |
| --- | --- |
| User A ("student") | `ana@example.test` / `Password123` / name "Ana Reyes" |
| User B ("intruder") | `ben@example.test` / `Password123` / name "Ben Cruz" |
| A's categories | Expense: *Food* `#4778F5`, *Transport* `#F5A623`; Income: *Allowance* `#2FBF71` |
| B's categories | Expense: *Books* `#9B51E0` |
| A's settings | PHP, PH, `Asia/Manila`, opening balance `2000.00` dated first day of current month |

**Canonical money scenario** (used by TC-DASH-02, TC-BUD-05, TC-REP-02) — all in the current month:

| Date | Type | Category | Amount |
| --- | --- | --- | --- |
| 1st | Income | Allowance | 5000.00 |
| 2nd | Expense | Food | 1500.00 |
| 3rd | Expense | Transport | 500.00 |
| 4th | Expense | Food | 1000.00 |
| 5th | Expense | (none) | 300.00 |

Expected: income `5000.00`, expenses `3300.00`, net `1700.00`, savings rate `34%`, balance `2000 + 5000 − 3300 = 3700.00`; Food share of expenses `2500/3300 = 75.76%`.

---

## 4. Authentication (TC-AUTH)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-AUTH-01 | P0 | Root redirect | Visit `/` while logged out | `302` to `/dashboard`, which in turn sends a guest to `/login`. No error page. |
| TC-AUTH-02 | P0 | Guest protection | Logged out, visit `/dashboard`, `/transactions`, `/budgets`, `/reports`, `/settings`, `/profile`, `/categories`, `/recurring`, `/savings-goals`, `/notifications` | Every one redirects to `/login`. After logging in you land on the originally requested page (intended URL), not always `/dashboard`. |
| TC-AUTH-03 | P0 | Register — happy path | `/register`: name "Ana Reyes", `ana@example.test`, `Password123` twice, tick terms, submit | Redirect to `/dashboard`; toast/banner *Welcome to MoneyMate.*; splash overlay shows *Setting up your space*; header shows initials "AR". DB: user + `user_settings` row with `opening_balance = 0`, `opening_balance_date` = first day of current month, currency PHP, timezone `Asia/Manila`. |
| TC-AUTH-04 | P0 | Register — missing terms | Fill everything but leave terms unchecked | Stays on `/register`; error *Please accept the Terms of Service and Privacy Policy.*; no user row created. |
| TC-AUTH-05 | P0 | Register — duplicate email | Register again with `ana@example.test` | Error *Email is already registered.*; no second row. |
| TC-AUTH-06 | P0 | Register — weak / mismatched password | `short` (5 chars); then `Password123` vs `Password124` | *Password must be at least 8 characters.* / *Passwords do not match.* Input preserved except passwords. |
| TC-AUTH-07 | P0 | Register — invalid email / empty name | `not-an-email`; blank name | Standard email validation error; *Please enter your full name.* |
| TC-AUTH-08 | P0 | Login — happy path | `ana@example.test` / `Password123` | Redirect to `/dashboard`; splash message *Opening your workspace*; session regenerated (old session cookie invalid). |
| TC-AUTH-09 | P0 | Login — wrong password | Correct email, `WrongPass1` | Stays on `/login`; *The password you entered is incorrect.*; generic enough not to reveal whether the email exists. |
| TC-AUTH-10 | P1 | Login — empty fields | Submit blank form | *Please enter your email address.* / *Please enter your password.* |
| TC-AUTH-11 | P1 | Login throttling | 5 failed attempts for the same email + IP, then a 6th | 6th attempt blocked with Laravel's throttle message mentioning the wait; counter clears after a successful login or the decay window. |
| TC-AUTH-12 | P1 | Remember me | Login with "Remember me" ticked, close browser, reopen | Still authenticated (persistent cookie). |
| TC-AUTH-13 | P0 | Logout | Click logout in the header/menu | Redirect `/login`; splash *Signing you out*; back button does not restore an authenticated page (session invalidated, CSRF token regenerated). |
| TC-AUTH-14 | P1 | Login page when already authenticated | Logged in, visit `/login` or `/register` | Redirected away from guest-only pages (no ability to log in twice). |

### 4.1 Password reset (TC-PWD)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-PWD-01 | P0 | Request reset — known email | `/forgot-password`, submit `ana@example.test` | Redirect to `/forgot-password/sent`; *If that email is registered, we have sent a reset link.*; email in `storage/logs/laravel.log`; on local, the "sent" page also exposes a dev reset link. |
| TC-PWD-02 | P0 | Request reset — unknown email | Submit `nobody@example.test` | Same "sent" page and **same** message (no account enumeration). No email queued. |
| TC-PWD-03 | P1 | Request reset — invalid input | Blank; `abc` | *Please enter your email address.* / *Please enter a valid university email address.* |
| TC-PWD-04 | P1 | Request reset — throttled | Submit the same email twice quickly | *Please wait a moment before requesting another reset link.* |
| TC-PWD-05 | P0 | Reset — happy path | Open the dev/link, set `NewPassword123` twice, submit | Redirect `/login`; *Password reset. You can now log in.*; old password rejected, new one works. |
| TC-PWD-06 | P0 | Reset — invalid/expired token | Open `/reset-password/bogus?email=ana@example.test` and submit | Error *This password reset link is invalid or has expired.*; email field preserved. |
| TC-PWD-07 | P1 | Reset — mismatch / short password | Submit unequal or 7-char passwords | *Passwords do not match.* / *Password must be at least 8 characters.* |
| TC-PWD-08 | P0 | Reset — token is single-use | Reuse the same link after a successful reset | Rejected with the invalid-token error. |
| TC-PWD-09 | P2 | Guest-only scope | Logged in, visit `/reset-password/{token}` | Redirected by the `guest` middleware. |

---

## 5. Dashboard (TC-DASH)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-DASH-01 | P0 | Splash shows once per session | Log in, observe splash, reload, log out and in again | Splash appears on first dashboard hit of the session only; after reload it is gone; a new login shows it again. |
| TC-DASH-02 | P0 | Month totals | Load canonical scenario for the current month | Cards show income `5,000.00`, expenses `3,300.00`, net `1,700.00`, savings rate `34%`, balance `3,700.00`. No rounding drift (`.00`, never `0.300000000000004`). |
| TC-DASH-03 | P0 | Empty state | New user with no transactions | Zeros and an empty-state prompt; no NaN/`null`/division error (savings rate must render as "—" or similar, not `0%` or an error). |
| TC-DASH-04 | P1 | Recent list | Canonical scenario | Exactly the 5 most recent transactions, newest `occurred_on` first, ties broken by newest id; private ones marked with the lock icon. |
| TC-DASH-05 | P1 | Month navigation | Move to the previous month and back | URL carries `?month=YYYY-MM`; totals, trend and recent list switch months; future months show zeros without error. |
| TC-DASH-06 | P1 | Invalid month parameter | Visit `/dashboard?month=banana` and `?month=2026-13` | Falls back to the current month; no 500. |
| TC-DASH-07 | P1 | Trend chart | Canonical data plus a transaction 3 months ago | Six labelled months ending with the selected month (labels `Mmm`); bars reflect monthly income/expense; months without data show zero. |
| TC-DASH-08 | P0 | Per-user isolation | Log in as B | B never sees A's numbers, transactions or balance. |
| TC-DASH-09 | P1 | Currency & formatting | Change default currency to USD, date format, load dashboard | Amounts use the new currency symbol/code and the configured date format; no `₱` leftovers. |

---

## 6. Transactions (TC-TXN)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-TXN-01 | P0 | Create expense | `/transactions/create`: Expense, `1500`, Food, today, "Groceries" | Redirect to `/transactions?month=YYYY-MM`; *Transaction saved.*; new row highlighted; totals update; currency stored from settings (PHP). |
| TC-TXN-02 | P0 | Create income | Income, `5000`, Allowance | Same, with income total increased. Income must not appear in expense breakdowns. |
| TC-TXN-03 | P0 | Amount validation | Try `0`, `-50`, `abc`, `1000000000`, blank | *Amount must be greater than zero.* / *Enter a valid amount.* / *Amount is too large.* / *Amount is required.* No row written in any case. |
| TC-TXN-04 | P0 | Future date rejected | Pick tomorrow's date | *The date cannot be in the future.*; date input keeps the value for correction. |
| TC-TXN-05 | P0 | Description length | 200 chars (pass), 201 chars (fail) | 200 accepted; 201 → *Description cannot exceed 200 characters.* |
| TC-TXN-06 | P0 | Category type mismatch | Type = Expense with income category *Allowance* | *Choose a category that matches the transaction type.* |
| TC-TXN-07 | P0 | Foreign category rejected | Craft a request with B's category id (edit the `category_id` value or use a client) | Validation error; the transaction is **not** created with another user's category. Shared (seeded, `user_id = null`) categories remain selectable. |
| TC-TXN-08 | P1 | Uncategorized | Leave category empty | Saves successfully; list and breakdown show an "Uncategorized" entry with the neutral colour `#A4B2C8`. |
| TC-TXN-09 | P1 | Private flag | Create with "Only visible to you" ticked | Row shows the lock + "private" label; CSV export prints *Private transaction* instead of the description. |
| TC-TXN-10 | P0 | Edit transaction | Change amount, category, date, type; save | *Transaction updated.*; totals and budget status recalculate; the row jumps to the correct month if the date moved; currency unchanged. |
| TC-TXN-11 | P0 | Edit — validation re-runs | Edit to a future date / zero amount | Same messages as create; nothing persisted. |
| TC-TXN-12 | P0 | Delete | Delete a row, confirm | *Transaction deleted.*; row gone; totals drop; soft delete in DB (`deleted_at` set, record retained). |
| TC-TXN-13 | P0 | Edit/delete someone else's transaction | As B, open `/transactions/{A-id}/edit` and send PUT/DELETE | `403`; no change to A's data. |
| TC-TXN-14 | P0 | List paging | Create 13+ transactions in the month | 12 per page, pagination links preserve `month`, `q`, `category`, `type` (`withQueryString`). |
| TC-TXN-15 | P1 | Search | Search `"Grocer"`; then `"%"`, `"_"`, `"!"` | Substring match is case-insensitive for the first; `%`, `_` and `!` are treated literally (escaped), not as SQL wildcards. |
| TC-TXN-16 | P1 | Filters | Combine category + type + search | All conditions AND together; filter values stay selected; clearing them restores the full month. |
| TC-TXN-17 | P1 | Month-scoped list | Navigate months | Only the selected month's rows appear; the header total matches the sum of that page set (not just the page). |
| TC-TXN-18 | P2 | Empty/long text rendering | Description with `<script>alert(1)</script>` and a very long word | Escaped as text (no alert, no HTML execution); layout does not overflow on mobile. |
| TC-TXN-19 | P2 | Untitled | Leave description blank | List shows *Untitled transaction* (never "null" or an empty cell crash). |

---

## 7. Categories (TC-CAT)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-CAT-01 | P1 | List | Open `/categories` | Own + shared default categories, grouped/ordered by type then `sort_order` then name; each row shows transaction count. |
| TC-CAT-02 | P1 | Create | Name "Coffee", Expense, `#4778F5`, sort 10 | *Category created.*; appears in transaction and budget pickers of matching type only. |
| TC-CAT-03 | P0 | Duplicate name | Create "Food" (Expense) again | *You already have a category with that name.* Creating "Food" as **Income** is allowed (uniqueness is per type). |
| TC-CAT-04 | P0 | Bad colour | Enter `blue`, `#12345`, `#GGGGGG` | *Use a hex color such as #4778F5.* Empty colour is allowed and falls back to the default swatch. |
| TC-CAT-05 | P1 | Name limits / sort order | 60 chars, 61 chars; sort `-1`, `70000` | 60 accepted; 61 rejected; sort order must be 0–65535. |
| TC-CAT-06 | P1 | Edit | Rename "Food" → "Meals", change colour and type | *Category updated.*; existing transactions now display "Meals"; spending totals re-group under the new name. |
| TC-CAT-07 | P0 | Delete with dependants | Delete a category that has transactions and a budget | *Category deleted.*; its budgets are deleted; its transactions survive and show as **Uncategorized** (`category_id` nulled). Row is soft-deleted. |
| TC-CAT-08 | P0 | Others' categories | As B, PUT/DELETE A's category id | `403`, unchanged. |
| TC-CAT-09 | P1 | Shared defaults | Try to edit a seeded shared category (`user_id = null`) | Not editable/deletable by a normal user (`403` or absent from the management list). |
| TC-CAT-10 | P2 | Deleted name reuse | Delete "Coffee", then create "Coffee" again | Allowed — the uniqueness rule ignores soft-deleted rows. |

---

## 8. Budgets (TC-BUD)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-BUD-01 | P0 | Create | `/budgets/create?month=YYYY-MM`: Food, limit `2000` | *Budget created.*; redirect to that month's list; row shows spent, remaining `2000 − spent`, percent bar. |
| TC-BUD-02 | P0 | One budget per category per month | Add Food again for the same month | *You already have a budget for that category this month.* Same category for a **different** month is allowed. |
| TC-BUD-03 | P0 | Only expense categories | Open the category picker | Income categories absent; categories already budgeted this month absent; shared expense defaults present. |
| TC-BUD-04 | P0 | Limit validation | `0`, `-1`, blank, `abc`, `1000000000` | *The limit must be greater than zero.* / *Enter a monthly limit.* / numeric message / *Amount is too large.* |
| TC-BUD-05 | P0 | Status thresholds (canonical data) | Food limit `2000`, spent `2500`; Transport limit `1000`, spent `500`; (none) limit `1000`, spent `300` | Food: **over** (spent > limit), percent `125%`, remaining `-500.00` shown as over. Transport: `50%` = on-track. Add one more `300` expense to Transport (spent `800`) → **near** at `80%`. |
| TC-BUD-06 | P0 | Ordering | Multiple budgets | Sorted by percent descending (most at-risk first). |
| TC-BUD-07 | P1 | Month scoping | Switch months | Only that month's budgets; previous-month budgets do not leak into the current month's list. |
| TC-BUD-08 | P1 | Edit | Change limit and/or month | *Budget updated.*; list reflects the new month and percent. Moving to a month where the category is already budgeted → uniqueness error. |
| TC-BUD-09 | P0 | Delete | Delete a budget | *Budget removed.*; the category becomes selectable again for that month. |
| TC-BUD-10 | P0 | Others' budgets | As B, edit/delete A's budget | `403`; no change. |
| TC-BUD-11 | P1 | Budget exceeded alert | With a Food budget of `2000` and `1900` spent, add a `200` Food expense | One `BudgetLimitExceeded` notification; banner says *Transaction saved. 1 new notification.* Adding another expense after already over the limit does **not** re-notify (only the crossing transaction alerts). |
| TC-BUD-12 | P2 | Empty state | Month with no budgets | Friendly empty state + CTA; no blank table headers. |

---

## 9. Recurring transactions (TC-REC)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-REC-01 | P1 | Create | `/recurring/create`: Expense, `500`, Food, monthly, next run today, active | *Recurring transaction created.*; listed ordered by nearest `next_run_on`; currency from settings. |
| TC-REC-02 | P0 | Date rules | `next_run_on` = yesterday; `end_on` before `next_run_on` | Past start rejected (`after_or_equal:today`); *end date* must be on/after the next run date. |
| TC-REC-03 | P1 | Frequency options | Inspect the selector | Daily / weekly / monthly / yearly (whatever `RecurrenceFrequency` exposes) — values submit and persist correctly. |
| TC-REC-04 | P1 | Edit / deactivate | Edit amount; untick active | *Recurring transaction updated.*; inactive rules are visibly marked and are excluded by the `due()` scope. |
| TC-REC-05 | P0 | Delete | Delete a rule | *Recurring transaction removed.*; it is not picked up by the next run; already-posted transactions remain. |
| TC-REC-06 | P0 | Others' rules | As B, edit/delete A's rule | `403`. |
| TC-REC-07 | P0 | Due posting | Rule due today, monthly; run `php artisan recurring:post-due` | Transaction created with `occurred_on` = the rule's `next_run_on`, `is_private = false`; `last_run_on` set; `next_run_on` advanced one month; `RecurringTransactionPosted` notification created. |
| TC-REC-08 | P0 | Catch-up cap | Rule with `next_run_on` 6 months ago, monthly, no end date | Up to **12** transactions posted in a single run (the loop's hard cap), `next_run_on` advanced accordingly; running again posts the remainder. Never an infinite loop. |
| TC-REC-09 | P0 | End date stops the rule | Monthly rule with `end_on` next month | After posting, `is_active` becomes false once the next computed date is after `end_on`. |
| TC-REC-10 | P1 | Alerts fire on posted transactions | Rule posts an amount ≥ 5000 (or crosses a budget) | The evaluator runs for each posted transaction, producing the same large-transaction/budget alerts as manual entry. |
| TC-REC-11 | P2 | No cron on InfinityFree | Deploy without cron, wait past the due date | **Nothing posts.** This is expected infrastructure limitation, not a bug: document it for the user (no scheduler ⇒ no recurring postings, no insights, no weekly email). |

---

## 10. Savings goals (TC-SAV)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-SAV-01 | P1 | Create | `/savings-goals/create`: "Laptop", target `30000`, target date next month, description | *Savings goal created.*; progress `0%`, remaining `30,000.00`. |
| TC-SAV-02 | P0 | Validation | target `0`/`-5`; target date yesterday; name 121 chars; description 501 chars | Greater-than-zero, `after_or_equal:today`, max-length errors; nothing saved. |
| TC-SAV-03 | P1 | Show page | Open a goal | Progress bar, saved/target/remaining amounts, contribution history newest-first. |
| TC-SAV-04 | P0 | Contribute | Add `5000` dated today with a note | *Contribution added.*; `saved_amount` becomes `5000.00`; entry appears in history; progress `17%` for a 30,000 target. |
| TC-SAV-05 | P0 | Contribution validation | `0`, `-1`, `abc`; date tomorrow | Greater-than-zero/numeric errors; *The date cannot be in the future.* No `saved_amount` change. |
| TC-SAV-06 | P0 | Completion | Contribute the exact remaining amount | Goal flips to completed (`is_completed = true`, `completed_at` set), progress shows `100%`, one `SavingsGoalReached` notification. |
| TC-SAV-07 | P0 | Overshoot | Contribute more than the remaining amount | Progress caps at `100%` (never `137%`), `saved_amount` records the real total, `remainingAmount()` is `0`. |
| TC-SAV-08 | P1 | Complete only once | Add another contribution to a completed goal | No second completion notification; no duplicate `completed_at` update. |
| TC-SAV-09 | P0 | Concurrency | Two simultaneous contributions (two tabs, submit fast) | `saved_amount` equals the sum of both — the row is locked for update; no lost increment. |
| TC-SAV-10 | P1 | Edit / delete | Rename, retarget, delete a goal | *Savings goal updated.* / *Savings goal removed.* Deleting removes its contributions (cascade) and stops appearing in the list. |
| TC-SAV-11 | P0 | Others' goals | As B, view/edit/contribute/delete A's goal | `403` for show/edit/update/delete/contribute. |
| TC-SAV-12 | P2 | Empty state | No goals | Empty state with CTA, no table skeleton. |

---

## 11. Reports and CSV export (TC-REP)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-REP-01 | P0 | Report page | `/reports` with canonical data | Income `5000.00`, expenses `3300.00`, net `1700.00`, 6-month trend, per-category breakdown with shares. |
| TC-REP-02 | P0 | Breakdown maths | Canonical data | Food `2500.00` / `75.76%`, Transport `500.00` / `15.15%`, Uncategorized `300.00` / `9.09%`; shares sum to 100% (±0.02 rounding). Colours match the category colours; uncategorized uses `#A4B2C8`. |
| TC-REP-03 | P1 | Income excluded | Add an income row | Breakdown lists expenses only; income affects totals but not the category shares. |
| TC-REP-04 | P1 | Month switch | Select another month | Page, trend and breakdown recalculate; empty month shows zeros, not an error or a division by zero. |
| TC-REP-05 | P0 | Export current month | Click export (range = month) | Downloads `moneymate-YYYY-MM.csv`, `Content-Type: text/csv`, UTF-8 BOM first, header `Date,Type,Category,Description,Amount,Currency`, rows in ascending date then id order, trailing blank line then `Period,<Month YYYY>`. |
| TC-REP-06 | P0 | Export all time | Range = all | Filename `moneymate-all.csv`; every transaction for that user only; `Period,All time`. |
| TC-REP-07 | P0 | Export custom range | From 1st to 15th | Filename `moneymate-YYYY-MM-DD-to-YYYY-MM-DD.csv`; inclusive of both endpoints; `Period,<from> to <to>`; transactions outside the range absent. |
| TC-REP-08 | P0 | Export validation | Custom range with missing `from`, missing `to`, `to` before `from` | *Choose a start date.* / *Choose an end date.* / *The end date must be on or after the start date.* No file download. Invalid month (`2026-13`) → *Choose a valid month.* |
| TC-REP-09 | P0 | Private rows | Export with a private transaction | Description cell reads *Private transaction*; category and amount still present. |
| TC-REP-10 | P0 | Formula injection | Description `=SUM(A1:A2)`, `+123`, `-5`, `@cmd` | Exported cells are prefixed with `'` so Excel/Sheets treat them as text, not formulas. Normal text is untouched. |
| TC-REP-11 | P0 | Export isolation | As B, export with range=all | B's file contains only B's rows — never A's. |
| TC-REP-12 | P1 | Empty export | New user, export all | File with BOM + header + blank period row; no exception on an empty result set. |
| TC-REP-13 | P2 | CSV special characters | Description containing comma, quote, newline, currency symbol | Properly quoted/escaped CSV that opens in Excel with correct columns (no shifted rows). |

---

## 12. Notifications (TC-NOT)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-NOT-01 | P1 | List & paging | `/notifications` after generating 20 alerts | 15 per page, newest first; unread visually distinct. |
| TC-NOT-02 | P1 | Mark one read | Open an unread notification and mark it read | Redirect back; *Notification marked as read.*; badge count decreases. |
| TC-NOT-03 | P1 | Mark all read | Click "mark all read" | *All notifications marked as read.*; unread badge disappears; only the current user's notifications are affected. |
| TC-NOT-04 | P0 | Others' notifications | As B, POST A's notification id | `404` (scoped lookup) — never marks it read. |
| TC-NOT-05 | P1 | Large transaction | Add an expense of exactly `5000` | One `LargeTransactionRecorded` notification; banner reports 1 new notification. `4999.99` does not alert. |
| TC-NOT-06 | P0 | Low balance | Opening balance `2000`, no income; expense `1200` (balance → `800`) | One `LowBalanceWarning`. An expense that keeps the balance above 1000 does not alert. |
| TC-NOT-07 | P0 | No duplicate low-balance alerts | Add a second expense while already below 1000 | No new low-balance notification (it only fires on the crossing transaction). |
| TC-NOT-08 | P1 | Multiple alerts in one save | One transaction that is large, crosses a budget and drops the balance | Banner: *Transaction saved. 3 new notifications.* Three distinct notifications. |
| TC-NOT-09 | P1 | No alerts when clean | Small transaction, no budget, healthy balance | Banner is exactly *Transaction saved.* with no notification count. |
| TC-NOT-10 | P2 | Bell badge and dropdown | Any page with 1 unread, then 12 unread | Bell badge shows `1`, then `9+` (capped); opening the bell lists the unread items with *Mark as read*, a *Mark all read* link and *View all notifications*; cleared after TC-NOT-03; empty dropdown says *You're all caught up.* |

---

## 13. Settings (TC-SET)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-SET-01 | P1 | Load | `/settings` | Defaults for a new user: PHP, PH, `Asia/Manila`, `MMM DD, YYYY`, weekly summary off, opening balance/date as set at registration; Google section shows "not connected". |
| TC-SET-02 | P0 | Save | Change currency USD, country US, date format, timezone, opening balance `500` dated today, weekly summary on | *Settings saved.*; persists across reload; dashboard currency/format/balance reflect it (balance = opening + transactions on/after the opening date). |
| TC-SET-03 | P0 | Validation | Currency `XYZ`; country `PHL`/`P1`; timezone `Mars/Base`; opening balance `9999999999`; invalid date | *Choose a supported currency.* / 2-alpha error / *Choose a valid time zone.* / *Opening balance is out of range.* / date error. Nothing saved. |
| TC-SET-04 | P0 | Opening balance date boundary | Opening balance `500` dated 15th; transactions on the 1st and 20th | Balance excludes the pre-15th transaction (opening date cuts off earlier rows) and includes the 20th; month totals still count both. |
| TC-SET-05 | P1 | Opening balance with future date | Set opening date tomorrow | Balance today shows `0` for the opening component (opening is ignored before its date) — must not show `500` early. |
| TC-SET-06 | P1 | Every currency option | Cycle through all currencies | Each saves, renders a valid symbol/ISO code, and does not corrupt previously stored amounts (amounts are not converted). |
| TC-SET-07 | P0 | Isolation | Change B's settings; check A | A's settings unchanged. |
| TC-SET-08 | P1 | Weekly summary toggle | Turn on, run `php artisan reports:send-weekly-summaries`; turn off, run again | On: one `WeeklySummary` mail in the log for that user. Off: none. |

---

## 14. Profile and account deletion (TC-PRO)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-PRO-01 | P1 | Load | `/profile` | Name, email, student ID, school prefilled; password and delete-account forms present. |
| TC-PRO-02 | P0 | Update details | Change name, email, student ID, school | *Profile updated.*; header initials/name update; new email works for login, old one does not. |
| TC-PRO-03 | P0 | Email uniqueness | Use `ben@example.test` | *Email is already registered.*; own current email can be resubmitted unchanged. |
| TC-PRO-04 | P1 | Field limits | Name 101 chars, school 151 chars, student ID 51 chars | Validation errors; nothing saved. |
| TC-PRO-05 | P0 | Change password | Correct current, `NewPassword123` twice | *Password changed.*; logout/login with the new password works; old password rejected. |
| TC-PRO-06 | P0 | Change password — wrong current | Wrong current password | *Your current password is incorrect.* Password unchanged. |
| TC-PRO-07 | P0 | Change password — mismatch/min | Mismatch, or 7 characters | *Passwords do not match.* / *Password must be at least 8 characters.* |
| TC-PRO-08 | P0 | Delete account — wrong password | Open the delete dialog, enter a wrong password | *Your password is incorrect.* Account intact. |
| TC-PRO-09 | P0 | Delete account — success | Correct password, confirm | Redirect `/login`; *Your account has been deleted.*; logged out and session invalidated; login with the old credentials fails. DB: transactions, budgets, categories and settings removed; user soft-deleted and anonymised (name *Deleted user*, email `deleted-<id>@deleted.moneymate.test`, student ID/school/avatar null). |
| TC-PRO-10 | P0 | Deleted account data leak | After deletion, check reports/notifications as another user | No trace of the deleted user's records; totals unaffected. |
| TC-PRO-11 | P1 | CSRF | Submit profile/password/delete forms without `_token` | `419 Page Expired`; no change. |

---

## 15. Google integration (TC-GOO)

Run the "configured" cases with a real Google Cloud OAuth client whose redirect URI is `${APP_URL}/auth/google/callback`.

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-GOO-01 | P1 | Not configured | Leave `GOOGLE_CLIENT_ID` empty, click Connect | Back on `/settings` with *Google sign-in is not configured yet.* No redirect to Google. |
| TC-GOO-02 | P0 | Happy path connect | Configured, click Connect, choose an account, consent | Redirected to Google with `state`, `access_type=offline`, `prompt=select_account`; back on `/settings` with *Google account linked.*; Google section now shows the linked email; tokens stored with scopes and expiry. |
| TC-GOO-03 | P0 | State mismatch | Start the flow, then hand-edit `state` in the callback URL | *Google authorization could not be verified. Please try again.* No account linked. |
| TC-GOO-04 | P0 | Missing code | `GET /auth/google/callback?state=<valid>` | *Google did not return an authorization code.* |
| TC-GOO-05 | P1 | Token exchange failure | Google returns 4xx/5xx or the network is down | *Google could not verify your account. Please try again.* (No stack trace page — this is the `RequestException`/`ConnectionException` catch.) |
| TC-GOO-06 | P1 | Reconnect | Connect again with a different Google account | Existing link is updated (`updateOrCreate`), not duplicated; new email shown. |
| TC-GOO-07 | P0 | Disconnect | Click disconnect | *Google account disconnected.*; link row deleted; Calendar sync then reports "connect first". |
| TC-GOO-08 | P1 | Sync without account | Click "Sync to Google Calendar" while disconnected | *Connect Google before syncing your calendar.* |
| TC-GOO-09 | P0 | Sync with account | Connected; click sync | *Synced N transaction(s) to Google Calendar.*; N matches the service's count; duplicates are not created on a second sync. |
| TC-GOO-10 | P1 | Sync failure | Revoke access in Google, then sync | *Google Calendar sync failed. Please reconnect Google.* No 500. |
| TC-GOO-11 | P0 | Throttle | Hit `/auth/google/redirect` 7+ times in a minute | `429` after 6 requests; clears after the window. |
| TC-GOO-12 | P1 | Cross-user | B's Google link never appears for A and vice-versa | Each user sees only their own connection state. |

---

## 16. Authorization, security and robustness (TC-SEC)

| ID | Pri | Scenario | Steps | Expected result |
| --- | --- | --- | --- | --- |
| TC-SEC-01 | P0 | IDOR sweep | As B, request every `/resource/{id}` (edit/update/delete/show) belonging to A: transactions, categories, budgets, recurring, savings goals, notifications | `403` (resources) or `404` (notifications); no data displayed, no mutation applied. |
| TC-SEC-02 | P0 | Scoped listings | As B, list every index page | Only B's rows plus shared defaults; A's private data absent from totals, filters, exports, dashboards. |
| TC-SEC-03 | P0 | Unauthenticated API-ish access | Logged out, POST/PUT/DELETE to every mutating route | Redirect to login (or `419`); nothing mutated. |
| TC-SEC-04 | P0 | CSRF tokens | Submit any form without a token (rename the input, or use `curl`) | `419 Page Expired`; no write. |
| TC-SEC-05 | P0 | XSS | Put `<img src=x onerror=alert(1)>` in transaction description, category name, savings goal name/description, profile name | Rendered escaped everywhere (list, dashboard, reports, notifications, CSV as literal text). No script execution. |
| TC-SEC-06 | P1 | SQL injection attempt | Search `"' OR 1=1 --"`, `%' OR '1'='1` | No error page, no extra rows; treated as literal search text. |
| TC-SEC-07 | P1 | Session fixation | Log in with a pre-set `laravel_session` cookie | Session ID regenerated on login; old ID unusable. |
| TC-SEC-08 | P1 | Password storage | Inspect the `users` table after registration | `password` is a bcrypt/argon hash, never plaintext; `remember_token` null until "remember me". |
| TC-SEC-09 | P1 | Debug off in production | With `APP_DEBUG=false`, trigger a 500 (e.g. stop MySQL mid-request) | Generic error page; no stack trace, env values or SQL exposed. |
| TC-SEC-10 | P1 | HTTPS forcing | `APP_URL=https://…` in production .env | All generated URLs use `https://` (forced scheme) and there is no mixed content. With an `http://` APP_URL (local), no forced redirect. |
| TC-SEC-11 | P2 | Health endpoint | `GET /up` | `200 OK` (Laravel health route) — useful for uptime checks. |
| TC-SEC-12 | P2 | 404 / 419 / 500 pages | Visit `/nope`, let a session expire on a POST | Branded, readable error pages; no raw framework output. |

---

## 17. Scheduled commands (TC-CMD)

Run locally with `php artisan <command>`; on InfinityFree these will not fire without cron (see TC-REC-11).

| ID | Pri | Command | Expected result |
| --- | --- | --- | --- |
| TC-CMD-01 | P0 | `recurring:post-due` | Prints `Posted N recurring transaction(s).`; only active, due, non-expired rules post; transactions, notifications and alert evaluation as per TC-REC-07..10. |
| TC-CMD-02 | P0 | `recurring:post-due` (idempotency) | Running twice in a row does not double-post the same date; the second run reports 0 (unless a rule advanced into a new due date). |
| TC-CMD-03 | P1 | `insights:generate-budget-insights` | Prints `Created N budget insight notification(s) for YYYY-MM.`; users with overspending/near-limit get `BudgetInsightAvailable` notifications. |
| TC-CMD-04 | P0 | Insights dedup | Run it twice for the same month | Second run creates 0 duplicates (dedup by insight key within the month). |
| TC-CMD-05 | P1 | Insights `--month=` | `--month=2026-10` | Insights computed for October; notification payload carries `2026-10`. |
| TC-CMD-06 | P0 | `reports:send-weekly-summaries` | Prints `Queued N weekly summary email(s).`; one mail per user with `weekly_summary_enabled = true` covering last week (Mon 00:00 → Sun 23:59) with income, expense and count. |
| TC-CMD-07 | P1 | Weekly summaries — disabled users | User with the toggle off | No email in the log for that user; count excludes them. |
| TC-CMD-08 | P1 | Scheduler wiring | `php artisan schedule:list` (Laravel 13) | Three entries: insights daily 07:00 Asia/Manila, recurring hourly, weekly summaries Monday 08:00 Asia/Manila; all `withoutOverlapping(60)` + `onOneServer`. |
| TC-CMD-09 | P2 | Empty data | Run all three with no users/transactions | Exit 0 with `0` counts; no exceptions. |

---

## 18. UI, responsive and cross-cutting smoke (TC-UI)

| ID | Pri | Scenario | Expected result |
| --- | --- | --- | --- |
| TC-UI-01 | P1 | Layout consistency | Every page shares the same header, nav, toast/banner area and footer; active nav item highlighted. |
| TC-UI-02 | P1 | Mobile 375px | Nav collapses to a usable menu; tables scroll or restack; no horizontal page scroll; forms usable one-handed. |
| TC-UI-03 | P1 | Tablet 768px / desktop 1440px | No overlapping cards, charts scale, sticky header does not cover content. |
| TC-UI-04 | P2 | Fonts/assets | Inter font loads (no FOUT/404 on the font host); icons render; no console 404s in DevTools. |
| TC-UI-05 | P2 | Keyboard & a11y | Tab order follows the visual order; all inputs have labels; focus rings visible; dialogs trap focus and close with Esc. |
| TC-UI-06 | P1 | Flash messages | Success banners auto-dismiss or can be dismissed; validation errors persist until fixed; no duplicate banner after refresh. |
| TC-UI-07 | P2 | Long lists | 100+ transactions render acceptably; pagination works; no N+1-induced page time > 2s locally (`category` is eager-loaded). |
| TC-UI-08 | P2 | Dark/light (if themed) | Both themes keep contrast ≥ 4.5:1 for body text and amounts. |

---

## 19. Known gaps and risk notes (expected, not bugs)

1. **No scheduler on InfinityFree** — recurring postings, budget insights and weekly summaries never run; everything request-driven still works. Test TC-REC-07..10 and TC-CMD-01..08 locally/with cron only.
2. **`is_private`** is a display/export concern inside a single account; it does not hide data from anyone else because each account is isolated anyway.
3. **Budget "over" boundary** is `spent > limit` (equal is not over) and "near" is `percent >= 80`.
4. **Currency changes do not convert** stored amounts — they only change presentation.
5. **Opening balance date** cuts the balance calculation, not the monthly totals; both behaviours are intentional.
6. **Catch-up posting is capped at 12 per rule per run** — a long-dormant rule needs several runs.
7. **Password reset email** requires real SMTP (`MAIL_MAILER=log` locally, `smtp` + port 587 on InfinityFree); `mail()` is disabled there.
8. Deleted users are **soft-deleted and anonymised**, so rows remain in the DB by design.

---

## 20. Results log

| Case ID | Tester | Date | Environment | Result | Defect / notes |
| --- | --- | --- | --- | --- | --- |
|  |  |  |  |  |  |
