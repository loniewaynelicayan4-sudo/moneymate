<?php

namespace Tests\Feature;

use App\Enums\RecurrenceFrequency;
use App\Enums\TransactionType;
use App\Models\RecurringTransaction;
use App\Models\User;
use App\Notifications\RecurringTransactionPosted;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecurringTransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-11-22 09:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_a_user_can_create_a_recurring_transaction(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('recurring.store'), [
                'type' => TransactionType::Expense->value,
                'amount' => '1200',
                'frequency' => RecurrenceFrequency::Monthly->value,
                'next_run_on' => '2026-12-01',
                'description' => 'Monthly rent',
                'is_active' => '1',
            ])
            ->assertRedirect(route('recurring.index'))
            ->assertSessionHas('status', 'Recurring transaction created.');

        $this->assertDatabaseHas('recurring_transactions', [
            'user_id' => $user->id,
            'description' => 'Monthly rent',
            'amount' => 1200,
            'frequency' => 'monthly',
            'is_active' => true,
        ]);
    }

    public function test_due_rules_post_transactions_and_advance_the_schedule(): void
    {
        $user = User::factory()->create();

        $rule = $user->recurringTransactions()->create([
            'type' => TransactionType::Income,
            'amount' => 5000,
            'currency' => 'PHP',
            'frequency' => RecurrenceFrequency::Daily,
            'next_run_on' => '2026-11-22',
            'description' => 'Daily allowance',
            'is_active' => true,
        ]);

        $this->artisan('recurring:post-due')->assertSuccessful();

        $transaction = $user->transactions()
            ->whereDate('occurred_on', '2026-11-22')
            ->firstOrFail();

        $this->assertSame('Daily allowance', $transaction->description);
        $this->assertSame(5000.0, (float) $transaction->amount);

        $this->assertSame('2026-11-23', $rule->fresh()->next_run_on->toDateString());
        $this->assertSame('2026-11-22', $rule->fresh()->last_run_on->toDateString());

        $notification = $user->notifications()->where('type', RecurringTransactionPosted::class)->firstOrFail();
        $this->assertStringContainsString('Daily allowance', $notification->message());
    }

    public function test_rules_past_their_end_date_are_not_posted(): void
    {
        $rule = RecurringTransaction::factory()->daily()->create([
            'end_on' => '2026-11-21',
        ]);

        $this->artisan('recurring:post-due')->assertSuccessful();

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame('2026-11-22', $rule->fresh()->next_run_on->toDateString());
    }

    public function test_a_user_cannot_edit_another_users_rule(): void
    {
        $rule = RecurringTransaction::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->get(route('recurring.edit', $rule))
            ->assertForbidden();
    }
}
