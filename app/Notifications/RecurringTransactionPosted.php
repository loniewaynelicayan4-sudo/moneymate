<?php

namespace App\Notifications;

use App\Models\RecurringTransaction;
use App\Models\Transaction;
use Illuminate\Notifications\Notification;

class RecurringTransactionPosted extends Notification
{
    public function __construct(
        public readonly RecurringTransaction $recurring,
        public readonly Transaction $transaction,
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
        $description = $this->transaction->description ?: $this->transaction->type->label();

        return [
            'title' => 'Recurring transaction posted',
            'message' => sprintf(
                '%s%s was automatically recorded for %s (%s).',
                $symbol,
                number_format((float) $this->transaction->amount, 2),
                $description,
                $this->recurring->frequency->label(),
            ),
            'advice' => 'No action needed. You can pause or edit this rule from Recurring transactions.',
            'severity' => 'info',
            'key' => 'recurring_'.$this->recurring->id.'_'.$this->transaction->id,
            'icon' => 'transactions',
            'url' => route('recurring.index'),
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
