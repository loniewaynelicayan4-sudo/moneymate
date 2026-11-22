<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\BudgetLimitExceeded;
use App\Notifications\LargeTransactionRecorded;
use App\Notifications\LowBalanceWarning;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('notifications.large_transaction_amount', 5000);
        config()->set('notifications.low_balance_threshold', 1000);
    }

    public function test_the_bell_shows_the_unread_count_and_recent_notifications(): void
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->for($user)->create(['amount' => 6000]);

        $user->notify(new LargeTransactionRecorded($transaction, 5000));
        $user->notify(new LowBalanceWarning(500, 1000));

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Notifications')
            ->assertSee('Large transaction recorded')
            ->assertSee('Low balance warning')
            ->assertSee('2');
    }

    public function test_the_notifications_page_only_lists_the_current_users_notifications(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $user->notify(new LowBalanceWarning(500, 1000));
        $other->notify(new LargeTransactionRecorded(
            Transaction::factory()->for($other)->create(['amount' => 6000]),
            5000,
        ));

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Low balance warning')
            ->assertDontSee('Large transaction recorded');
    }

    public function test_the_notifications_page_shows_an_empty_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('No notifications yet');
    }

    public function test_a_user_can_mark_a_notification_as_read(): void
    {
        $user = User::factory()->create();
        $user->notify(new LowBalanceWarning(500, 1000));
        $notification = $user->notifications()->firstOrFail();

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect()
            ->assertSessionHas('status', 'Notification marked as read.');

        $this->assertNotNull($notification->fresh()->read_at);
        $this->assertSame(0, $user->unreadNotifications()->count());
    }

    public function test_a_user_cannot_mark_another_users_notification_as_read(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $other->notify(new LowBalanceWarning(500, 1000));
        $notification = $other->notifications()->firstOrFail();

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_a_user_can_mark_all_notifications_as_read(): void
    {
        $user = User::factory()->create();
        $user->notify(new LowBalanceWarning(500, 1000));
        $user->notify(new LargeTransactionRecorded(
            Transaction::factory()->for($user)->create(['amount' => 6000]),
            5000,
        ));

        $this->actingAs($user)
            ->post(route('notifications.read-all'))
            ->assertRedirect()
            ->assertSessionHas('status', 'All notifications marked as read.');

        $this->assertSame(0, $user->unreadNotifications()->count());
    }

    public function test_a_large_transaction_creates_a_notification_and_a_toast(): void
    {
        $user = User::factory()->create();
        $user->setting()->update(['opening_balance' => 20000]);

        $this->actingAs($user)
            ->post(route('transactions.store'), [
                'type' => 'expense',
                'amount' => '6000',
                'occurred_on' => now()->toDateString(),
                'description' => 'New laptop',
            ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Transaction saved. 1 new notification.');

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $user->id,
            'type' => LargeTransactionRecorded::class,
        ]);
    }

    public function test_a_small_transaction_does_not_create_a_notification(): void
    {
        $user = User::factory()->create();
        $user->setting()->update(['opening_balance' => 20000]);

        $this->actingAs($user)
            ->post(route('transactions.store'), [
                'type' => 'expense',
                'amount' => '250',
                'occurred_on' => now()->toDateString(),
            ])
            ->assertSessionHas('status', 'Transaction saved.');

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_exceeding_a_budget_creates_a_single_notification(): void
    {
        $user = User::factory()->create();
        $user->setting()->update(['opening_balance' => 20000]);
        $category = Category::factory()->expense()->create();

        Budget::factory()->for($user)->for($category)->create([
            'amount' => 500,
            'month' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->create([
            'category_id' => $category->id,
            'amount' => 400,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'amount' => '200',
            'category_id' => $category->id,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $user->id,
            'type' => BudgetLimitExceeded::class,
        ]);
        $this->assertDatabaseCount('notifications', 1);

        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'amount' => '50',
            'category_id' => $category->id,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->assertDatabaseCount('notifications', 1);
    }

    public function test_a_balance_dropping_below_the_threshold_creates_a_notification(): void
    {
        $user = User::factory()->create();
        $user->setting()->update([
            'opening_balance' => 1200,
            'opening_balance_date' => now()->startOfMonth()->toDateString(),
        ]);

        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'amount' => '300',
            'occurred_on' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('transactions', 1);
        $this->assertSame(900.0, (float) $user->balanceAsOf(now()));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $user->id,
            'type' => LowBalanceWarning::class,
        ]);
        $this->assertDatabaseCount('notifications', 1);
    }
}
