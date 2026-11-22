<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class LowBalanceWarning extends Notification
{
    public function __construct(
        public readonly float $balance,
        public readonly float $threshold,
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

        return [
            'title' => 'Low balance warning',
            'message' => sprintf(
                'Your balance is now %s%s, below the %s%s warning level.',
                $symbol,
                number_format($this->balance, 2),
                $symbol,
                number_format($this->threshold, 2),
            ),
            'icon' => 'alert',
            'url' => route('dashboard'),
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
