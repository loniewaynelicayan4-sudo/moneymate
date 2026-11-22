<?php

namespace App\Http\Controllers\Concerns;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\BudgetLimitExceeded;
use App\Notifications\LargeTransactionRecorded;
use App\Notifications\LowBalanceWarning;

trait EvaluatesTransactionAlerts
{
    /**
     * Send the alerts triggered by a newly recorded transaction.
     */
    protected function sendTransactionAlerts(User $user, Transaction $transaction): int
    {
        $sent = 0;

        $largeTransactionAmount = (float) config('notifications.large_transaction_amount');

        if ($largeTransactionAmount > 0 && (float) $transaction->amount >= $largeTransactionAmount) {
            $user->notify(new LargeTransactionRecorded($transaction, $largeTransactionAmount));
            $sent++;
        }

        $sent += $this->notifyIfBudgetExceeded($user, $transaction);
        $sent += $this->notifyIfBalanceIsLow($user, $transaction);

        return $sent;
    }

    private function notifyIfBudgetExceeded(User $user, Transaction $transaction): int
    {
        if ($transaction->type !== TransactionType::Expense || $transaction->category_id === null) {
            return 0;
        }

        $month = $transaction->occurred_on->copy()->startOfMonth();
        $budget = $user->budgets()
            ->where('category_id', $transaction->category_id)
            ->whereDate('month', $month->toDateString())
            ->first();

        if ($budget === null) {
            return 0;
        }

        $spending = $user->categoryTotalsForMonth($month)->keyBy('category_id');
        $spent = (float) ($spending->get($transaction->category_id)?->total ?? 0);
        $limit = (float) $budget->amount;
        $previousSpent = $spent - (float) $transaction->amount;

        if ($previousSpent > $limit || $spent <= $limit) {
            return 0;
        }

        $user->notify(new BudgetLimitExceeded($budget, $spent));

        return 1;
    }

    private function notifyIfBalanceIsLow(User $user, Transaction $transaction): int
    {
        $threshold = (float) config('notifications.low_balance_threshold');

        if ($threshold <= 0) {
            return 0;
        }

        $balance = $user->balanceAsOf($transaction->occurred_on);
        $previousBalance = $user->balanceAsOf($transaction->occurred_on, $transaction);

        if ($previousBalance < $threshold || $balance >= $threshold) {
            return 0;
        }

        $user->notify(new LowBalanceWarning($balance, $threshold));

        return 1;
    }
}
