<?php

namespace Tests\Feature;

use App\Models\SavingsGoal;
use App\Models\User;
use App\Notifications\SavingsGoalReached;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavingsGoalTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_create_a_savings_goal(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('savings-goals.store'), [
                'name' => 'Emergency fund',
                'target_amount' => '10000',
                'target_date' => now()->addMonths(3)->toDateString(),
            ])
            ->assertRedirect(route('savings-goals.index'))
            ->assertSessionHas('status', 'Savings goal created.');

        $this->assertDatabaseHas('savings_goals', [
            'user_id' => $user->id,
            'name' => 'Emergency fund',
            'target_amount' => 10000,
        ]);
    }

    public function test_contributions_update_progress_and_notify_when_the_goal_is_reached(): void
    {
        $user = User::factory()->create();
        $goal = SavingsGoal::factory()->for($user)->create([
            'name' => 'Laptop fund',
            'target_amount' => 1000,
        ]);

        $this->actingAs($user)
            ->post(route('savings-goals.contribute', $goal), [
                'amount' => '600',
                'contributed_on' => now()->toDateString(),
                'note' => 'March savings',
            ])
            ->assertRedirect(route('savings-goals.show', $goal));

        $this->assertFalse($goal->fresh()->is_completed);
        $this->assertSame(600.0, (float) $goal->fresh()->saved_amount);

        $this->actingAs($user)
            ->post(route('savings-goals.contribute', $goal), [
                'amount' => '400',
                'contributed_on' => now()->toDateString(),
            ])
            ->assertRedirect(route('savings-goals.show', $goal));

        $goal->refresh();

        $this->assertTrue($goal->is_completed);
        $this->assertNotNull($goal->completed_at);
        $this->assertSame(100, $goal->progressPercentage());
        $this->assertSame(0.0, $goal->remainingAmount());
        $this->assertSame(2, $goal->contributions()->count());
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $user->id,
            'type' => SavingsGoalReached::class,
        ]);
    }

    public function test_invalid_contributions_are_rejected(): void
    {
        $user = User::factory()->create();
        $goal = SavingsGoal::factory()->for($user)->create();

        $this->actingAs($user)
            ->post(route('savings-goals.contribute', $goal), [
                'amount' => '0',
                'contributed_on' => now()->toDateString(),
            ])
            ->assertSessionHasErrors('amount');
    }

    public function test_a_user_cannot_contribute_to_another_users_goal(): void
    {
        $goal = SavingsGoal::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->post(route('savings-goals.contribute', $goal), [
                'amount' => '100',
                'contributed_on' => now()->toDateString(),
            ])
            ->assertForbidden();
    }

    public function test_the_goals_page_lists_the_users_goals(): void
    {
        $user = User::factory()->create();
        $goal = SavingsGoal::factory()->for($user)->create(['name' => 'Japan trip']);

        $this->actingAs($user)
            ->get(route('savings-goals.index'))
            ->assertOk()
            ->assertSee('Japan trip');

        $this->assertDatabaseHas('savings_goals', ['id' => $goal->id]);
    }
}
