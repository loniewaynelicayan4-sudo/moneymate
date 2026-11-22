<?php

namespace Database\Seeders;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'demo@moneymate.test'],
            [
                'name' => 'Lonie Wayne Licayan',
                'password' => Hash::make('password'),
                'student_id' => '2023-00123',
                'school' => 'Cebu Institute of Technology – University',
            ]
        );

        $user->setting()->update([
            'default_currency' => 'PHP',
            'country_code' => 'PH',
            'date_format' => 'MMM DD, YYYY',
            'timezone' => 'Asia/Manila',
            'opening_balance' => 3000,
            'opening_balance_date' => now()->startOfMonth()->toDateString(),
        ]);

        if ($user->transactions()->exists()) {
            return;
        }

        $categories = Category::query()->whereNull('user_id')->get()->keyBy(fn (Category $category): string => $category->type->value.'|'.$category->name);
        $today = now();

        $entries = [
            ['expense', 'Food', 'Campus lunch with friends', 180, 24],
            ['expense', 'Groceries', 'Weekly groceries', 400, 20],
            ['expense', 'Utilities', 'Electricity bill', 150, 18],
            ['expense', 'Transport', 'Weekend travel', 200, 15],
            ['expense', 'Transport', 'Monthly transit pass', 250, 12],
            ['expense', 'Education', 'Reference book', 300, 8],
            ['expense', 'Groceries', 'Grocery run', 120, 6],
            ['expense', 'Housing', 'Monthly apartment rent', 1800, 5],
            ['expense', 'Food', 'Coffee and snacks', 100, 2],
            ['income', 'Allowance', 'Monthly family allowance', 2200, 3],
            ['income', 'Scholarship', 'Student scholarship', 600, 10],
            ['income', 'Part-time work', 'Campus bookstore job', 1200, 22],
        ];

        foreach ($entries as [$type, $categoryName, $description, $amount, $day]) {
            $date = now()->startOfMonth()->addDays(max(0, min($day, $today->day) - 1));

            Transaction::query()->create([
                'user_id' => $user->id,
                'category_id' => $categories->get($type.'|'.$categoryName)?->id,
                'type' => $type,
                'amount' => $amount,
                'currency' => 'PHP',
                'occurred_on' => $date->toDateString(),
                'description' => $description,
            ]);
        }

        $this->seedTrendMonths($user, $categories);
    }

    /**
     * A few months of history so the trend chart has shape on first load.
     *
     * @param  Collection<string, Category>  $categories
     */
    private function seedTrendMonths(User $user, $categories): void
    {
        $plan = [
            [3800, 2950],
            [3950, 3300],
            [4100, 3050],
            [3700, 3400],
            [4000, 3150],
        ];

        foreach ($plan as $index => [$income, $expenses]) {
            $month = now()->startOfMonth()->subMonths(5 - $index);

            Transaction::query()->create([
                'user_id' => $user->id,
                'category_id' => $categories->get('income|Allowance')?->id,
                'type' => TransactionType::Income,
                'amount' => $income,
                'currency' => 'PHP',
                'occurred_on' => $month->copy()->day(2)->toDateString(),
                'description' => 'Monthly family allowance',
            ]);

            Transaction::query()->create([
                'user_id' => $user->id,
                'category_id' => $categories->get('expense|Housing')?->id,
                'type' => TransactionType::Expense,
                'amount' => $expenses,
                'currency' => 'PHP',
                'occurred_on' => $month->copy()->day(5)->toDateString(),
                'description' => 'Housing and living costs',
            ]);
        }
    }
}
