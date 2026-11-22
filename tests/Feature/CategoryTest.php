<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_create_their_own_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('categories.store'), [
                'name' => 'Rent',
                'type' => 'expense',
                'color' => '#4778F5',
                'sort_order' => 10,
            ])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'user_id' => $user->id,
            'name' => 'Rent',
            'type' => 'expense',
            'sort_order' => 10,
            'is_system' => false,
        ]);
    }

    public function test_categories_index_shows_only_the_users_own_categories(): void
    {
        $user = User::factory()->create();
        $user->categories()->create([
            'name' => 'My rent',
            'type' => TransactionType::Expense,
        ]);
        Category::factory()->expense()->create(['name' => 'Shared food']);

        $this->actingAs($user)
            ->get(route('categories.index'))
            ->assertOk()
            ->assertSee('My rent')
            ->assertDontSee('Shared food');
    }

    public function test_duplicate_category_names_are_rejected(): void
    {
        $user = User::factory()->create();
        $user->categories()->create([
            'name' => 'Rent',
            'type' => TransactionType::Expense,
        ]);

        $this->actingAs($user)
            ->post(route('categories.store'), [
                'name' => 'Rent',
                'type' => 'expense',
            ])
            ->assertSessionHasErrors('name');
    }

    public function test_system_categories_cannot_be_edited(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create(['name' => 'Shared food']);

        $this->actingAs($user)
            ->get(route('categories.edit', $category))
            ->assertForbidden();
    }

    public function test_another_users_category_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $category = User::factory()->create()->categories()->create([
            'name' => 'Private category',
            'type' => TransactionType::Expense,
        ]);

        $this->actingAs($user)
            ->put(route('categories.update', $category), [
                'name' => 'Renamed',
                'type' => 'expense',
            ])
            ->assertForbidden();
    }

    public function test_deleting_a_category_also_removes_its_budgets(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create([
            'name' => 'Rent',
            'type' => TransactionType::Expense,
        ]);
        $budget = Budget::factory()->for($user)->for($category)->create();

        $this->actingAs($user)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertSoftDeleted($category);
        $this->assertDatabaseMissing('budgets', ['id' => $budget->id]);
    }
}
