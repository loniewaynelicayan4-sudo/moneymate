<?php

namespace App\Notifications;

use App\Models\SavingsGoal;
use Illuminate\Notifications\Notification;

class SavingsGoalReached extends Notification
{
    public function __construct(public readonly SavingsGoal $goal) {}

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

        return [
            'title' => 'Savings goal reached',
            'message' => sprintf(
                'You reached your %s goal with %s%s saved.',
                $this->goal->name,
                $symbol,
                number_format((float) $this->goal->saved_amount, 2),
            ),
            'advice' => 'Nice work. Consider setting a new target so the momentum continues.',
            'severity' => 'info',
            'key' => 'savings_goal_reached_'.$this->goal->id,
            'icon' => 'reports',
            'url' => route('savings-goals.index'),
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
