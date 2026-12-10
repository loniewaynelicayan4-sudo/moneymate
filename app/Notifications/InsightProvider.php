<?php

namespace App\Notifications;

use App\Models\User;
use Carbon\CarbonInterface;

interface InsightProvider
{
    /**
     * @return array<int, BudgetInsight>
     */
    public function analyze(User $user, CarbonInterface $month): array;
}
