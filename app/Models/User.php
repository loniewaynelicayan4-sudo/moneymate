<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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

    public function setting(): UserSetting
    {
        return $this->settings()->firstOrCreate([], [
            'default_currency' => 'PHP',
            'country_code' => 'PH',
            'date_format' => 'MMM DD, YYYY',
            'timezone' => 'Asia/Manila',
        ]);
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
            ->whereBetween('occurred_on', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as aggregate')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $income = (float) ($grouped->get('income')?->total ?? 0);
        $expenses = (float) ($grouped->get('expense')?->total ?? 0);

        return [
            'income' => $income,
            'expenses' => $expenses,
            'net' => $income - $expenses,
            'income_count' => (int) ($grouped->get('income')?->aggregate ?? 0),
            'expense_count' => (int) ($grouped->get('expense')?->aggregate ?? 0),
            'balance' => $this->balanceAsOf($end),
            'savings_rate' => $income > 0 ? (($income - $expenses) / $income) * 100 : null,
        ];
    }

    public function balanceAsOf(CarbonInterface $date): float
    {
        $setting = $this->setting();
        $opening = (float) $setting->opening_balance;

        if ($setting->opening_balance_date !== null && $setting->opening_balance_date->gt($date)) {
            $opening = 0.0;
        }

        $query = $this->transactions()
            ->where('occurred_on', '<=', $date->toDateString());

        if ($setting->opening_balance_date !== null) {
            $query->where('occurred_on', '>=', $setting->opening_balance_date->toDateString());
        }

        $sums = $query
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return $opening + (float) ($sums['income'] ?? 0) - (float) ($sums['expense'] ?? 0);
    }

    /**
     * Income and expense totals for each of the given months.
     *
     * @return array<int, array{month: CarbonInterface, label: string, income: float, expenses: float}>
     */
    public function trend(CarbonInterface $endMonth, int $months = 6): array
    {
        $trend = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = $endMonth->copy()->startOfMonth()->subMonths($i);
            $totals = $this->totalsForMonth($month);

            $trend[] = [
                'month' => $month,
                'label' => $month->format('M'),
                'income' => $totals['income'],
                'expenses' => $totals['expenses'],
            ];
        }

        return $trend;
    }
}
