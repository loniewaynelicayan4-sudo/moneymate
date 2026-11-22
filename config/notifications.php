<?php

return [
    'large_transaction_amount' => (float) env('LARGE_TRANSACTION_AMOUNT', 5000),

    'low_balance_threshold' => (float) env('LOW_BALANCE_THRESHOLD', 1000),
];
