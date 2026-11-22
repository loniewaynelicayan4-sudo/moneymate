<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'default_currency',
    'country_code',
    'date_format',
    'timezone',
    'weekly_summary_enabled',
    'two_step_enabled',
    'notifications_seen_at',
    'opening_balance',
    'opening_balance_date',
])]
class UserSetting extends Model
{
    use HasFactory;

    public const CURRENCIES = [
        'PHP' => 'Philippine peso (₱)',
        'USD' => 'US dollar ($)',
        'EUR' => 'Euro (€)',
        'GBP' => 'British pound (£)',
        'JPY' => 'Japanese yen (¥)',
    ];

    public const DATE_FORMATS = [
        'MMM DD, YYYY' => 'Nov 22, 2026',
        'DD MMM YYYY' => '22 Nov 2026',
        'YYYY-MM-DD' => '2026-11-22',
        'MM/DD/YYYY' => '11/22/2026',
        'DD/MM/YYYY' => '22/11/2026',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weekly_summary_enabled' => 'boolean',
            'two_step_enabled' => 'boolean',
            'notifications_seen_at' => 'datetime',
            'opening_balance' => 'decimal:2',
            'opening_balance_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function currencySymbol(): string
    {
        return match ($this->default_currency) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            default => '₱',
        };
    }

    public function formattedDate(CarbonInterface $date): string
    {
        return match ($this->date_format) {
            'DD MMM YYYY' => $date->format('d M Y'),
            'YYYY-MM-DD' => $date->format('Y-m-d'),
            'MM/DD/YYYY' => $date->format('m/d/Y'),
            'DD/MM/YYYY' => $date->format('d/m/Y'),
            default => $date->format('M d, Y'),
        };
    }
}
