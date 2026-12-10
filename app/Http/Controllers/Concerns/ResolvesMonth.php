<?php

namespace App\Http\Controllers\Concerns;

use Carbon\Carbon;
use Throwable;

trait ResolvesMonth
{
    /**
     * Resolve a YYYY-MM query value into the first day of that month.
     */
    protected function resolveMonth(?string $value): Carbon
    {
        if (is_string($value) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value) === 1) {
            try {
                return Carbon::createFromFormat('Y-m-d', $value.'-01')->startOfMonth();
            } catch (Throwable) {
                // Fall through to the current month.
            }
        }

        return now()->startOfMonth();
    }
}
