<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserSetting>
 */
class UserSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'default_currency' => 'PHP',
            'country_code' => 'PH',
            'date_format' => 'MMM DD, YYYY',
            'timezone' => 'Asia/Manila',
            'weekly_summary_enabled' => true,
            'two_step_enabled' => false,
            'opening_balance' => 0,
            'opening_balance_date' => now()->startOfMonth()->toDateString(),
        ];
    }
}
