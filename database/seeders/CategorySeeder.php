<?php

namespace Database\Seeders;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Shared default categories available to every account.
     */
    public function run(): void
    {
        $categories = [
            ['Food', TransactionType::Expense, '#E35D6A', 10],
            ['Groceries', TransactionType::Expense, '#F2994A', 20],
            ['Transport', TransactionType::Expense, '#4778F5', 30],
            ['Housing', TransactionType::Expense, '#0F4C75', 40],
            ['Utilities', TransactionType::Expense, '#7B879A', 50],
            ['Education', TransactionType::Expense, '#9B51E0', 60],
            ['Health', TransactionType::Expense, '#16A878', 70],
            ['Entertainment', TransactionType::Expense, '#E7D9C9', 80],
            ['Allowance', TransactionType::Income, '#16A878', 10],
            ['Scholarship', TransactionType::Income, '#4778F5', 20],
            ['Part-time work', TransactionType::Income, '#0F4C75', 30],
            ['Other income', TransactionType::Income, '#7B879A', 40],
        ];

        foreach ($categories as [$name, $type, $color, $sortOrder]) {
            Category::query()->firstOrCreate(
                [
                    'user_id' => null,
                    'type' => $type->value,
                    'name' => $name,
                ],
                [
                    'color' => $color,
                    'is_system' => true,
                    'sort_order' => $sortOrder,
                ]
            );
        }
    }
}
