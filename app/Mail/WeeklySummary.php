<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WeeklySummary extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly User $user,
        public readonly string $periodLabel,
        public readonly float $income,
        public readonly float $expense,
        public readonly int $transactionCount,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your MoneyMate weekly summary');
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.weekly-summary',
            with: [
                'name' => $this->user->name,
                'periodLabel' => $this->periodLabel,
                'income' => $this->income,
                'expense' => $this->expense,
                'net' => $this->income - $this->expense,
                'transactionCount' => $this->transactionCount,
                'symbol' => $this->user->setting()->currencySymbol(),
                'dashboardUrl' => route('dashboard'),
            ],
        );
    }
}
