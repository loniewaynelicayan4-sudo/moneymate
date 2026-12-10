<?php

namespace App\Models;

use App\Enums\RecurrenceFrequency;
use App\Enums\TransactionType;
use Database\Factories\RecurringTransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'category_id',
    'type',
    'amount',
    'currency',
    'frequency',
    'next_run_on',
    'last_run_on',
    'end_on',
    'description',
    'is_active',
])]
class RecurringTransaction extends Model
{
    /** @use HasFactory<RecurringTransactionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'amount' => 'decimal:2',
            'frequency' => RecurrenceFrequency::class,
            'next_run_on' => 'date',
            'last_run_on' => 'date',
            'end_on' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeDue(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->whereDate('next_run_on', '<=', now()->toDateString())
            ->where(function (Builder $query): void {
                $query->whereNull('end_on')
                    ->orWhereDate('end_on', '>=', now()->toDateString());
            });
    }

    public function recordTransaction(): Transaction
    {
        $runDate = $this->next_run_on->copy();

        $transaction = $this->user->transactions()->create([
            'category_id' => $this->category_id,
            'type' => $this->type,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'occurred_on' => $runDate,
            'description' => $this->description,
            'is_private' => false,
        ]);

        $nextRunOn = $this->frequency->nextDate($runDate);

        $this->update([
            'last_run_on' => $runDate,
            'next_run_on' => $nextRunOn,
            'is_active' => $this->end_on === null || ! $nextRunOn->gt($this->end_on),
        ]);

        return $transaction;
    }
}
