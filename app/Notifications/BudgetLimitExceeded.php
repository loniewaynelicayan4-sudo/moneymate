<?php

namespace App\Notifications;

use App\Models\Budget;
use Illuminate\Notifications\Notification;

class BudgetLimitExceeded extends Notification
{
    public function __construct(
        public readonly Budget $budget,
        public readonly float $spent,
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
        $symbol = $notifiable->setting()->currencySymbol();
        $limit = (float) $this->budget->amount;
        $overage = max(0.0, $this->spent - $limit);

        return [
            'title' => 'Budget limit exceeded',
            'message' => sprintf(
                '%s spending reached %s%s, over the %s%s limit.',
                $this->budget->category?->name ?? 'This category',
                $symbol,
                number_format($this->spent, 2),
                $symbol,
                number_format($limit, 2),
            ),
            'advice' => sprintf(
                'Pause non-essential spending here and either cover the %s%s overage from another category or raise next month\'s budget by that amount.',
                $symbol,
                number_format($overage, 2),
            ),
            'severity' => 'danger',
            'key' => 'budget_over_'.$this->budget->id.'_'.$this->budget->month->format('Y-m'),
            'icon' => 'alert',
            'url' => route('budgets.index', ['month' => $this->budget->month->format('Y-m')]),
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
