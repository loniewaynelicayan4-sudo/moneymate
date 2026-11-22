<?php

namespace Database\Factories;

use App\Enums\RecurrenceFrequency;
use App\Enums\TransactionType;
use App\Models\RecurringTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RecurringTransaction>
 */
class RecurringTransactionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => null,
            'type' => TransactionType::Expense,
            'amount' => fake()->randomFloat(2, 100, 2000),
            'currency' => 'PHP',
            'frequency' => RecurrenceFrequency::Monthly,
            'next_run_on' => now()->addMonth()->toDateString(),
            'end_on' => null,
            'description' => fake()->sentence(3),
            'is_active' => true,
        ];
    }

    public function income(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => TransactionType::Income,
        ]);
    }

    public function daily(): static
    {
        return $this->state(fn (array $attributes): array => [
            'frequency' => RecurrenceFrequency::Daily,
            'next_run_on' => now()->toDateString(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
