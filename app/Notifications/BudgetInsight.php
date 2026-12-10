<?php

namespace App\Notifications;

/**
 * @param  array<string, mixed>  $metadata
 */
final readonly class BudgetInsight
{
    public function __construct(
        public string $key,
        public string $title,
        public string $message,
        public string $advice,
        public string $severity,
        public string $icon,
        public string $url,
        public array $metadata = [],
    ) {}
}
