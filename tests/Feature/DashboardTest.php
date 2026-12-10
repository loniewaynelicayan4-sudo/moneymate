<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_dashboard_reports_balance_income_and_expenses(): void
    {
        $user = User::factory()->create();
        $user->setting()->update([
            'opening_balance' => 1000,
            'opening_balance_date' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->income()->create([
            'amount' => 500,
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->create([
            'amount' => 200,
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('1,300.00')
            ->assertSee('500.00')
            ->assertSee('200.00');
    }

    public function test_balance_ignores_transactions_before_the_opening_balance_date(): void
    {
        $user = User::factory()->create();
        $user->setting()->update([
            'opening_balance' => 1000,
            'opening_balance_date' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->income()->create([
            'amount' => 5000,
            'occurred_on' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->create([
            'amount' => 100,
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        $this->assertSame(900.0, $user->balanceAsOf(now()));
    }

    public function test_dashboard_can_show_a_previous_month(): void
    {
        $user = User::factory()->create();

        Transaction::factory()->for($user)->income()->create([
            'amount' => 750,
            'occurred_on' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard', ['month' => now()->subMonthNoOverflow()->format('Y-m')]))
            ->assertOk()
            ->assertSee('750.00');
    }
}
