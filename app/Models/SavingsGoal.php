<?php

namespace App\Models;

use App\Notifications\SavingsGoalReached;
use Database\Factories\SavingsGoalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

#[Fillable([
    'user_id',
    'name',
    'target_amount',
    'saved_amount',
    'target_date',
    'description',
    'is_completed',
    'completed_at',
])]
class SavingsGoal extends Model
{
    /** @use HasFactory<SavingsGoalFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'saved_amount' => 'decimal:2',
            'target_date' => 'date',
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(SavingsContribution::class, 'savings_goal_id')->latest('contributed_on');
    }

    public function progressPercentage(): int
    {
        $target = (float) $this->target_amount;

        if ($target <= 0) {
            return 0;
        }

        return (int) min(100, round(((float) $this->saved_amount / $target) * 100));
    }

    public function remainingAmount(): float
    {
        return max(0, (float) $this->target_amount - (float) $this->saved_amount);
    }

    public function addContribution(float $amount, ?string $note = null, ?string $contributedOn = null): SavingsContribution
    {
        return DB::transaction(function () use ($amount, $note, $contributedOn): SavingsContribution {
            $goal = static::query()->lockForUpdate()->findOrFail($this->id);

            $contribution = $goal->contributions()->create([
                'amount' => $amount,
                'contributed_on' => $contributedOn ?? now()->toDateString(),
                'note' => $note,
            ]);

            $goal->increment('saved_amount', $amount);
            $goal->refresh();

            if (! $goal->is_completed && (float) $goal->saved_amount >= (float) $goal->target_amount) {
                $goal->update([
                    'is_completed' => true,
                    'completed_at' => now(),
                ]);

                $goal->user->notify(new SavingsGoalReached($goal));
            }

            $this->refresh();

            return $contribution;
        });
    }
}
