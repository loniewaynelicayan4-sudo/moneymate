<?php

namespace App\Notifications;

use App\Models\Budget;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

class RuleBasedInsightProvider implements InsightProvider
{
    /**
     * @return array<int, BudgetInsight>
     */
    public function analyze(User $user, CarbonInterface $month): array
    {
        $monthStart = $month->copy()->startOfMonth();
        $monthEnd = $month->copy()->endOfMonth();
        $today = now()->copy()->startOfDay();

        $daysInMonth = $monthStart->daysInMonth;
        $elapsedDays = $today->lessThan($monthStart)
            ? 0
            : min($daysInMonth, max(0, $today->greaterThan($monthEnd) ? $daysInMonth : $today->day));

        $progress = $daysInMonth > 0 ? $elapsedDays / $daysInMonth : 0.0;
        $daysLeft = max(0, $daysInMonth - $elapsedDays);
        $symbol = $user->setting()->currencySymbol();
        $totals = $user->totalsForMonth($month);

        /** @var EloquentCollection<int, Budget> $budgets */
        $budgets = $user->budgets()
            ->with('category')
            ->whereDate('month', $monthStart->toDateString())
            ->get();

        $spending = $user->categoryTotalsForMonth($month)->keyBy('category_id');
        $insights = [];

        foreach ($budgets as $budget) {
            $limit = (float) $budget->amount;

            if ($limit <= 0 || $progress < (float) config('insights.underutilized.month_progress')) {
                continue;
            }

            $spent = (float) ($spending->get($budget->category_id)?->total ?? 0);

            if ($spent > $limit * (float) config('insights.underutilized.spent_ratio')) {
                continue;
            }

            $remaining = max(0.0, $limit - $spent);

            if ($remaining <= 0) {
                continue;
            }

            $categoryName = $budget->category?->name ?? 'this category';

            $insights[] = new BudgetInsight(
                key: 'budget_underutilized_'.$budget->id,
                title: 'Budget under-used: '.$categoryName,
                message: sprintf(
                    'You have spent %s of your %s %s budget with %d day%s left.',
                    $this->money($spent, $symbol),
                    $this->money($limit, $symbol),
                    $categoryName,
                    $daysLeft,
                    $daysLeft === 1 ? '' : 's',
                ),
                advice: sprintf(
                    'Consider moving %s to savings or reallocating it to a category that needs it. If this keeps happening, lower next month\'s budget to match your actual spending.',
                    $this->money($remaining, $symbol),
                ),
                severity: 'info',
                icon: 'wallet',
                url: route('budgets.index', ['month' => $month->format('Y-m')]),
                metadata: ['month' => $month->format('Y-m'), 'budget_id' => $budget->id],
            );
        }

        $target = (float) config('insights.savings.monthly_target');

        if (
            $target > 0
            && $totals['income'] > 0
            && $progress >= (float) config('insights.underutilized.month_progress')
        ) {
            $expected = $target * $progress;
            $actual = (float) $totals['net'];

            if ($actual < $expected) {
                $gap = max(0.01, $expected - $actual);

                $insights[] = new BudgetInsight(
                    key: 'savings_behind_'.$month->format('Y-m'),
                    title: 'Savings below plan',
                    message: sprintf(
                        'You have kept %s so far this month, but %s was on track by now.',
                        $this->money(max(0.0, $actual), $symbol),
                        $this->money($expected, $symbol),
                    ),
                    advice: sprintf(
                        'Try trimming %s from discretionary spending over the remaining days, or set a smaller monthly target that better matches your income.',
                        $this->money($gap, $symbol),
                    ),
                    severity: 'warning',
                    icon: 'reports',
                    url: route('reports.index'),
                    metadata: ['month' => $month->format('Y-m')],
                );
            }
        }

        if (
            $budgets->isEmpty()
            && $totals['expenses'] > 0
            && $progress >= (float) config('insights.no_budget.month_progress')
        ) {
            $insights[] = new BudgetInsight(
                key: 'no_budget_'.$month->format('Y-m'),
                title: 'No budget set for this month',
                message: sprintf(
                    'You have spent %s this month without a budget plan.',
                    $this->money((float) $totals['expenses'], $symbol),
                ),
                advice: 'Create budgets for your top spending categories so overspending is flagged early and you can see what is safe to spend.',
                severity: 'warning',
                icon: 'wallet',
                url: route('budgets.create', ['month' => $month->format('Y-m')]),
                metadata: ['month' => $month->format('Y-m')],
            );
        }

        return $insights;
    }

    private function money(float $amount, string $symbol): string
    {
        return $symbol.number_format($amount, 2);
    }
}
