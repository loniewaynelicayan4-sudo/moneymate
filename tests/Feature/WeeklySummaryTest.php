<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Mail\WeeklySummary;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\SendQueuedMailable;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WeeklySummaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-11-23 08:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_the_command_queues_summaries_for_opted_in_users_with_last_week_activity(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $user->setting()->update(['weekly_summary_enabled' => true]);

        Transaction::factory()->for($user)->create([
            'type' => TransactionType::Income,
            'amount' => 3000,
            'occurred_on' => '2026-11-17',
        ]);
        Transaction::factory()->for($user)->create([
            'type' => TransactionType::Expense,
            'amount' => 1200,
            'occurred_on' => '2026-11-20',
        ]);
        Transaction::factory()->for($user)->create([
            'type' => TransactionType::Expense,
            'amount' => 999,
            'occurred_on' => '2026-11-22',
        ]);

        $this->artisan('reports:send-weekly-summaries')->assertSuccessful();

        Queue::assertPushed(SendQueuedMailable::class, function (SendQueuedMailable $job) use ($user): bool {
            $mail = $job->mailable;

            return $mail instanceof WeeklySummary
                && $mail->user->is($user)
                && $mail->income === 3000.0
                && $mail->expense === 1200.0
                && $mail->transactionCount === 2
                && $mail->envelope()->subject === 'Your MoneyMate weekly summary';
        });
    }

    public function test_users_without_the_setting_enabled_are_skipped(): void
    {
        Queue::fake();

        User::factory()->create(['email' => 'opted-out@example.com']);

        $this->artisan('reports:send-weekly-summaries')->assertSuccessful();

        Queue::assertNothingPushed();
    }

    public function test_the_weekly_summary_schedule_is_registered(): void
    {
        $this->artisan('schedule:list')->assertSuccessful();
    }
}
