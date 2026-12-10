<?php

namespace App\Models;

use App\Enums\TransactionType;
use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

#[Fillable(['name', 'email', 'password', 'student_id', 'school', 'avatar_path'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function settings(): HasOne
    {
        return $this->hasOne(UserSetting::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    public function notifications(): MorphMany
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')->latest();
    }

    public function googleAccount(): HasOne
    {
        return $this->hasOne(UserGoogleAccount::class);
    }

    public function recurringTransactions(): HasMany
    {
        return $this->hasMany(RecurringTransaction::class);
    }

    public function savingsGoals(): HasMany
    {
        return $this->hasMany(SavingsGoal::class);
    }

    public function setting(): UserSetting
    {
        if ($this->relationLoaded('settings') && $this->settings !== null) {
            return $this->settings;
        }

        $setting = $this->settings()->firstOrCreate([], [
            'default_currency' => 'PHP',
            'country_code' => 'PH',
            'date_format' => 'MMM DD, YYYY',
            'timezone' => 'Asia/Manila',
        ]);

        $this->setRelation('settings', $setting);

        return $setting;
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'U';
    }

    /**
     * @return array{income: float, expenses: float, net: float, income_count: int, expense_count: int, balance: float, savings_rate: float|null}
     */
    public function totalsForMonth(CarbonInterface $month): array
    {
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        $grouped = $this->transactions()
            ->between($start->toDateString(), $end->toDateString())
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as aggregate')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $income = (float) ($grouped->get(TransactionType::Income->value)?->total ?? 0);
        $expenses = (float) ($grouped->get(TransactionType::Expense->value)?->total ?? 0);

        return [
            'income' => $income,
            'expenses' => $expenses,
            'net' => $income - $expenses,
            'income_count' => (int) ($grouped->get(TransactionType::Income->value)?->aggregate ?? 0),
            'expense_count' => (int) ($grouped->get(TransactionType::Expense->value)?->aggregate ?? 0),
            'balance' => $this->balanceAsOf($end),
            'savings_rate' => $income > 0 ? (($income - $expenses) / $income) * 100 : null,
        ];
    }

    /**
     * @return Collection<int, Transaction>
     */
    public function categoryTotalsForMonth(CarbonInterface $month): Collection
    {
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        return $this->transactions()
            ->ofType(TransactionType::Expense)
            ->between($start->toDateString(), $end->toDateString())
            ->selectRaw('category_id, SUM(amount) as total, COUNT(*) as aggregate')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->get();
    }

    public function balanceAsOf(CarbonInterface $date, ?Transaction $except = null): float
    {
        $setting = $this->setting();
        $opening = (float) $setting->opening_balance;

        if ($setting->opening_balance_date !== null && $setting->opening_balance_date->gt($date)) {
            $opening = 0.0;
        }

        $query = $this->transactions()
            ->when($except !== null, fn ($query) => $query->whereKeyNot($except->getKey()))
            ->where('occurred_on', '<=', $date->copy()->endOfDay());

        if ($setting->opening_balance_date !== null) {
            $query->where('occurred_on', '>=', $setting->opening_balance_date->copy()->startOfDay());
        }

        $sums = $query
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return $opening
            + (float) ($sums[TransactionType::Income->value] ?? 0)
            - (float) ($sums[TransactionType::Expense->value] ?? 0);
    }

    /**
     * Income and expense totals for each of the given months.
     *
     * @return array<int, array{month: CarbonInterface, label: string, income: float, expenses: float}>
     */
    public function trend(CarbonInterface $endMonth, int $months = 6): array
    {
        $start = $endMonth->copy()->startOfMonth()->subMonths($months - 1);
        $end = $endMonth->copy()->endOfMonth();

        $rows = $this->transactions()
            ->between($start->toDateString(), $end->toDateString())
            ->selectRaw('substr(occurred_on, 1, 7) as period, type, SUM(amount) as total')
            ->groupBy('period', 'type')
            ->get();

        $totals = $rows->mapWithKeys(function (Transaction $row): array {
            $type = $row->type instanceof TransactionType ? $row->type->value : (string) $row->type;

            return [$row->getAttribute('period').'|'.$type => (float) $row->total];
        });

        $trend = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = $endMonth->copy()->startOfMonth()->subMonths($i);
            $key = $month->format('Y-m');

            $trend[] = [
                'month' => $month,
                'label' => $month->format('M'),
                'income' => $totals->get($key.'|'.TransactionType::Income->value, 0.0),
                'expenses' => $totals->get($key.'|'.TransactionType::Expense->value, 0.0),
            ];
        }

        return $trend;
    }
}
