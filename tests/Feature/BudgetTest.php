<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_create_a_monthly_budget(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create();

        $this->actingAs($user)
            ->post(route('budgets.store'), [
                'category_id' => $category->id,
                'month' => now()->format('Y-m'),
                'amount' => '3500',
            ])
            ->assertRedirect(route('budgets.index', ['month' => now()->format('Y-m')]));

        $this->assertDatabaseHas('budgets', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'month' => now()->startOfMonth()->toDateString(),
            'amount' => 3500,
        ]);
    }

    public function test_budget_index_shows_spending_progress(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create(['name' => 'Groceries']);
        Budget::factory()->for($user)->for($category)->create(['amount' => 500]);
        Transaction::factory()->for($user)->create([
            'category_id' => $category->id,
            'amount' => 200,
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('budgets.index'))
            ->assertOk()
            ->assertSee('Groceries')
            ->assertSee('200.00')
            ->assertSee('40% of limit');
    }

    public function test_duplicate_budgets_for_the_same_category_and_month_are_rejected(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create();
        Budget::factory()->for($user)->for($category)->create();

        $this->actingAs($user)
            ->post(route('budgets.store'), [
                'category_id' => $category->id,
                'month' => now()->format('Y-m'),
                'amount' => 100,
            ])
            ->assertSessionHasErrors('category_id');
    }

    public function test_another_users_budget_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $budget = Budget::factory()->create();

        $this->actingAs($user)
            ->put(route('budgets.update', $budget), [
                'category_id' => $budget->category_id,
                'month' => now()->format('Y-m'),
                'amount' => 100,
            ])
            ->assertForbidden();
    }

    public function test_a_user_can_delete_their_own_budget(): void
    {
        $user = User::factory()->create();
        $budget = Budget::factory()->for($user)->create();

        $this->actingAs($user)
            ->delete(route('budgets.destroy', $budget))
            ->assertRedirect(route('budgets.index', ['month' => $budget->month->format('Y-m')]));

        $this->assertDatabaseMissing('budgets', ['id' => $budget->id]);
    }
}
