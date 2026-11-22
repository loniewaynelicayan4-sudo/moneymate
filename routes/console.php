<?php

use App\Enums\TransactionType;
use App\Mail\WeeklySummary;
use App\Models\RecurringTransaction;
use App\Models\User;
use App\Notifications\BudgetInsightAvailable;
use App\Notifications\InsightProvider;
use App\Notifications\RecurringTransactionPosted;
use App\Notifications\TransactionAlertEvaluator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('insights:generate-budget-insights {--month=}', function (InsightProvider $provider): void {
    $month = $this->option('month')
        ? Carbon::parse($this->option('month'))->startOfMonth()
        : now()->copy()->startOfMonth();

    $monthKey = $month->format('Y-m');
    $start = $month->copy()->startOfMonth();
    $end = $month->copy()->endOfMonth()->endOfDay();
    $created = 0;

    User::query()->chunkById(100, function (EloquentCollection $users) use ($provider, $month, $monthKey, $start, $end, &$created): void {
        foreach ($users as $user) {
            $existingKeys = $user->notifications()
                ->where('type', BudgetInsightAvailable::class)
                ->whereBetween('created_at', [$start, $end])
                ->get()
                ->map(fn ($notification) => $notification->key())
                ->filter()
                ->values()
                ->all();

            foreach ($provider->analyze($user, $month) as $insight) {
                if (in_array($insight->key, $existingKeys, true)) {
                    continue;
                }

                $user->notify(new BudgetInsightAvailable($insight, $monthKey));
                $existingKeys[] = $insight->key;
                $created++;
            }
        }
    });

    $this->info("Created {$created} budget insight notification(s) for {$monthKey}.");
})->purpose('Generate actionable budget insight notifications');

Artisan::command('recurring:post-due', function (TransactionAlertEvaluator $alertEvaluator): void {
    $posted = 0;

    RecurringTransaction::query()->with(['user', 'category'])->due()->chunkById(50, function ($rules) use ($alertEvaluator, &$posted): void {
        foreach ($rules as $rule) {
            $attempts = 0;

            while ($attempts < 12 && $rule->is_active && $rule->next_run_on->lessThanOrEqualTo(today())) {
                $transaction = $rule->recordTransaction();

                $rule->user->notify(new RecurringTransactionPosted($rule, $transaction));
                $alertEvaluator->handle($rule->user, $transaction);

                $rule->refresh();
                $posted++;
                $attempts++;
            }
        }
    });

    $this->info("Posted {$posted} recurring transaction(s).");
})->purpose('Post due recurring transactions');

Artisan::command('reports:send-weekly-summaries', function (): void {
    $start = now()->copy()->startOfWeek()->subWeek();
    $end = now()->copy()->startOfWeek()->subSecond();
    $sent = 0;

    User::query()
        ->whereHas('settings', fn ($query) => $query->where('weekly_summary_enabled', true))
        ->chunkById(50, function ($users) use ($start, $end, &$sent): void {
            foreach ($users as $user) {
                $transactions = $user->transactions()
                    ->whereBetween('occurred_on', [$start->toDateString(), $end->toDateString()])
                    ->get();

                $income = (float) $transactions->where('type', TransactionType::Income)->sum('amount');
                $expense = (float) $transactions->where('type', TransactionType::Expense)->sum('amount');

                Mail::to($user->email)->send(new WeeklySummary(
                    $user,
                    $start->format('M D').' – '.$end->format('M D, Y'),
                    $income,
                    $expense,
                    $transactions->count(),
                ));

                $sent++;
            }
        });

    $this->info("Queued {$sent} weekly summary email(s).");
})->purpose('Queue weekly income and expense summaries');

Schedule::command('insights:generate-budget-insights')
    ->timezone('Asia/Manila')
    ->dailyAt('07:00')
    ->withoutOverlapping(60)
    ->onOneServer();

Schedule::command('recurring:post-due')
    ->hourly()
    ->withoutOverlapping(60)
    ->onOneServer();

Schedule::command('reports:send-weekly-summaries')
    ->timezone('Asia/Manila')
    ->weeklyOn(1, '08:00')
    ->withoutOverlapping(60)
    ->onOneServer();
