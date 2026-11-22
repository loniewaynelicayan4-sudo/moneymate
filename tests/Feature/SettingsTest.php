<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('settings.update'), [
                'default_currency' => 'USD',
                'country_code' => 'US',
                'date_format' => 'YYYY-MM-DD',
                'timezone' => 'America/New_York',
                'weekly_summary_enabled' => '1',
                'opening_balance' => '1250.50',
                'opening_balance_date' => now()->toDateString(),
            ])
            ->assertRedirect(route('settings.edit'));

        $setting = $user->fresh()->setting();

        $this->assertSame('USD', $setting->default_currency);
        $this->assertSame('America/New_York', $setting->timezone);
        $this->assertSame('1250.50', $setting->opening_balance);
        $this->assertTrue($setting->weekly_summary_enabled);
    }

    public function test_invalid_timezone_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('settings.update'), [
                'default_currency' => 'PHP',
                'country_code' => 'PH',
                'date_format' => 'MMM DD, YYYY',
                'timezone' => 'Mars/Olympus',
                'opening_balance' => '0',
            ])
            ->assertSessionHasErrors('timezone');
    }
}
