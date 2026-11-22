<?php

use App\Models\User;
use App\Notifications\BudgetInsightAvailable;
use App\Notifications\InsightProvider;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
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

Schedule::command('insights:generate-budget-insights')
    ->timezone('Asia/Manila')
    ->dailyAt('07:00')
    ->withoutOverlapping(60)
    ->onOneServer();
