<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_index_only_lists_the_users_own_transactions(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        Transaction::factory()->for($user)->create(['description' => 'Mine']);
        Transaction::factory()->for($other)->create(['description' => 'Not mine']);

        $this->actingAs($user)
            ->get(route('transactions.index'))
            ->assertOk()
            ->assertSee('Mine')
            ->assertDontSee('Not mine');
    }

    public function test_a_user_can_create_a_transaction(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create();

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'amount' => '24.50',
            'category_id' => $category->id,
            'occurred_on' => now()->toDateString(),
            'description' => 'Campus lunch',
            'is_private' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'amount' => 24.50,
            'description' => 'Campus lunch',
            'is_private' => true,
        ]);
    }

    public function test_amount_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('transactions.store'), [
                'type' => 'expense',
                'occurred_on' => now()->toDateString(),
            ])
            ->assertSessionHasErrors('amount');
    }

    public function test_future_dates_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('transactions.store'), [
                'type' => 'expense',
                'amount' => '10',
                'occurred_on' => now()->addDay()->toDateString(),
            ])
            ->assertSessionHasErrors('occurred_on');
    }

    public function test_category_must_match_the_transaction_type(): void
    {
        $user = User::factory()->create();
        $incomeCategory = Category::factory()->income()->create();

        $this->actingAs($user)
            ->post(route('transactions.store'), [
                'type' => 'expense',
                'amount' => '10',
                'category_id' => $incomeCategory->id,
                'occurred_on' => now()->toDateString(),
            ])
            ->assertSessionHasErrors('category_id');
    }

    public function test_users_cannot_edit_another_users_transaction(): void
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->create();

        $this->actingAs($user)
            ->get(route('transactions.edit', $transaction))
            ->assertForbidden();
    }

    public function test_users_can_delete_their_own_transaction(): void
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->for($user)->create();

        $this->actingAs($user)
            ->delete(route('transactions.destroy', $transaction))
            ->assertRedirect(route('transactions.index'));

        $this->assertSoftDeleted($transaction);
    }

    public function test_transactions_can_be_filtered_by_search_and_type(): void
    {
        $user = User::factory()->create();

        Transaction::factory()->for($user)->create([
            'description' => 'Groceries at the mall',
            'type' => TransactionType::Expense,
            'occurred_on' => now()->toDateString(),
        ]);

        Transaction::factory()->for($user)->income()->create([
            'description' => 'Scholarship payout',
            'occurred_on' => now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('transactions.index', ['q' => 'Groceries']))
            ->assertOk()
            ->assertSee('Groceries at the mall')
            ->assertDontSee('Scholarship payout');
    }
}
