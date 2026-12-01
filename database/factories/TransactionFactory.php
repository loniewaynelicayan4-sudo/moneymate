<?php

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => null,
            'type' => TransactionType::Expense,
            'amount' => fake()->randomFloat(2, 50, 5000),
            'currency' => 'PHP',
            'occurred_on' => now()->startOfMonth()->addDays(fake()->numberBetween(0, 20))->toDateString(),
            'description' => fake()->sentence(3),
            'is_private' => false,
        ];
    }

    public function income(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => TransactionType::Income,
        ]);
    }
}
