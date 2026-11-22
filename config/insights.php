<?php

return [
    'underutilized' => [
        'month_progress' => (float) env('INSIGHT_UNDERUTILIZED_MONTH_PROGRESS', 0.6),
        'spent_ratio' => (float) env('INSIGHT_UNDERUTILIZED_SPENT_RATIO', 0.4),
    ],

    'savings' => [
        'monthly_target' => (float) env('MONTHLY_SAVINGS_TARGET', 2000),
    ],

    'no_budget' => [
        'month_progress' => (float) env('INSIGHT_NO_BUDGET_MONTH_PROGRESS', 0.5),
    ],
];
