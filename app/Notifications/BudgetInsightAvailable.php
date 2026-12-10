<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class BudgetInsightAvailable extends Notification
{
    public function __construct(
        public readonly BudgetInsight $insight,
        public readonly string $month,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->insight->title,
            'message' => $this->insight->message,
            'advice' => $this->insight->advice,
            'severity' => $this->insight->severity,
            'icon' => $this->insight->icon,
            'url' => $this->insight->url,
            'key' => $this->insight->key,
            'month' => $this->month,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
