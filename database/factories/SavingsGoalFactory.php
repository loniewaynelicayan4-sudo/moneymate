<?php

namespace Database\Factories;

use App\Models\SavingsGoal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SavingsGoal>
 */
class SavingsGoalFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(3, true),
            'target_amount' => fake()->randomFloat(2, 5000, 50000),
            'saved_amount' => 0,
            'target_date' => now()->addMonths(6)->toDateString(),
            'description' => fake()->optional()->sentence(),
            'is_completed' => false,
            'completed_at' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'saved_amount' => $attributes['target_amount'],
            'is_completed' => true,
            'completed_at' => now(),
        ]);
    }
}
