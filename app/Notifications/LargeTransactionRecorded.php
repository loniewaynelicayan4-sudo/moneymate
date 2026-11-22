<?php

namespace App\Notifications;

use App\Enums\TransactionType;
use App\Models\Transaction;
use Illuminate\Notifications\Notification;

class LargeTransactionRecorded extends Notification
{
    public function __construct(
        public readonly Transaction $transaction,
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
        $description = $this->transaction->description
            ?: ($this->transaction->type === TransactionType::Income ? 'Income' : 'Expense');

        return [
            'title' => 'Large transaction recorded',
            'message' => sprintf(
                '%s%s was recorded for %s.',
                $symbol,
                number_format((float) $this->transaction->amount, 2),
                $description,
            ),
            'icon' => 'trending-up',
            'url' => route('transactions.index', ['month' => $this->transaction->occurred_on->format('Y-m')]),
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
