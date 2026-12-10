<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\BudgetInsightAvailable;
use App\Notifications\BudgetLimitExceeded;
use App\Notifications\InsightProvider;
use App\Notifications\RuleBasedInsightProvider;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InsightTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-11-22 10:00:00'));

        config()->set('insights.savings.monthly_target', 2000);
        config()->set('insights.underutilized.month_progress', 0.6);
        config()->set('insights.underutilized.spent_ratio', 0.4);
        config()->set('insights.no_budget.month_progress', 0.5);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_the_default_insight_provider_is_rule_based(): void
    {
        $this->assertInstanceOf(RuleBasedInsightProvider::class, app(InsightProvider::class));
    }

    public function test_an_underused_budget_creates_an_actionable_insight(): void
    {
        $user = $this->userWithBalance(20000);
        $category = Category::factory()->expense()->create();

        $budget = Budget::factory()->for($user)->for($category)->create([
            'amount' => 5000,
            'month' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => 500,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->artisan('insights:generate-budget-insights')->assertSuccessful();

        $notification = $user->notifications()
            ->where('type', BudgetInsightAvailable::class)
            ->firstOrFail();

        $this->assertSame('budget_underutilized_'.$budget->id, $notification->key());
        $this->assertStringContainsString('Budget under-used', $notification->title());
        $this->assertStringContainsString('Consider moving', $notification->advice());
        $this->assertSame('info', $notification->severity());
    }

    public function test_a_behind_plan_savings_result_creates_an_insight(): void
    {
        $user = $this->userWithBalance(20000);

        Transaction::factory()->for($user)->create([
            'type' => TransactionType::Income,
            'amount' => 3000,
            'occurred_on' => now()->toDateString(),
        ]);
        Transaction::factory()->for($user)->create([
            'type' => TransactionType::Expense,
            'amount' => 2500,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->artisan('insights:generate-budget-insights')->assertSuccessful();

        $notifications = $user->notifications()
            ->where('type', BudgetInsightAvailable::class)
            ->get();

        $keys = $notifications->map(fn ($notification) => $notification->key())->all();

        $this->assertContains('savings_behind_2026-11', $keys);
        $this->assertContains('no_budget_2026-11', $keys);

        $savingsInsight = $notifications->first(fn ($notification) => $notification->key() === 'savings_behind_2026-11');

        $this->assertStringContainsString('Savings below plan', $savingsInsight->title());
        $this->assertStringContainsString('Try trimming', $savingsInsight->advice());
        $this->assertSame('warning', $savingsInsight->severity());
    }

    public function test_spending_without_a_budget_creates_a_reminder_insight(): void
    {
        $user = $this->userWithBalance(20000);

        Transaction::factory()->for($user)->create([
            'type' => TransactionType::Expense,
            'amount' => 1000,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->artisan('insights:generate-budget-insights')->assertSuccessful();

        $notification = $user->notifications()
            ->where('type', BudgetInsightAvailable::class)
            ->firstOrFail();

        $this->assertSame('no_budget_2026-11', $notification->key());
        $this->assertStringContainsString('No budget set', $notification->title());
        $this->assertStringContainsString('Create budgets', $notification->advice());
    }

    public function test_the_same_insight_is_not_created_twice_for_a_month(): void
    {
        $user = $this->userWithBalance(20000);
        $category = Category::factory()->expense()->create();

        Budget::factory()->for($user)->for($category)->create([
            'amount' => 5000,
            'month' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => 500,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->artisan('insights:generate-budget-insights')->assertSuccessful();
        $this->artisan('insights:generate-budget-insights')->assertSuccessful();

        $this->assertSame(1, $user->notifications()->where('type', BudgetInsightAvailable::class)->count());
    }

    public function test_an_over_budget_notification_includes_actionable_advice(): void
    {
        $user = $this->userWithBalance(20000);
        $category = Category::factory()->expense()->create();

        Budget::factory()->for($user)->for($category)->create([
            'amount' => 500,
            'month' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => 400,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->actingAs($user)->post(route('transactions.store'), [
            'type' => TransactionType::Expense->value,
            'amount' => '200',
            'category_id' => $category->id,
            'occurred_on' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        $notification = $user->notifications()
            ->where('type', BudgetLimitExceeded::class)
            ->firstOrFail();

        $this->assertStringContainsString('Pause non-essential spending', $notification->advice());
        $this->assertSame('danger', $notification->severity());
    }

    public function test_new_scheduled_insights_show_an_in_app_toast_once(): void
    {
        $user = $this->userWithBalance(20000);
        $user->setting()->update(['notifications_seen_at' => now()->subDay()]);
        $category = Category::factory()->expense()->create();

        Budget::factory()->for($user)->for($category)->create([
            'amount' => 5000,
            'month' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => 500,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->artisan('insights:generate-budget-insights')->assertSuccessful();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('1 new budget insight is ready.');

        $this->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('1 new budget insight is ready.');
    }

    public function test_the_insight_toast_is_suppressed_on_the_notifications_page(): void
    {
        $user = $this->userWithBalance(20000);
        $user->setting()->update(['notifications_seen_at' => now()->subDay()]);
        $category = Category::factory()->expense()->create();

        Budget::factory()->for($user)->for($category)->create([
            'amount' => 5000,
            'month' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->for($user)->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => 500,
            'occurred_on' => now()->toDateString(),
        ]);

        $this->artisan('insights:generate-budget-insights')->assertSuccessful();

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertDontSee('new budget insight');

        $this->assertNotSame(
            now()->subDay()->toDateTimeString(),
            $user->setting()->fresh()->notifications_seen_at?->toDateTimeString(),
        );
    }

    private function userWithBalance(float $balance): User
    {
        $user = User::factory()->create();

        $user->setting()->update([
            'opening_balance' => $balance,
            'opening_balance_date' => now()->startOfMonth()->toDateString(),
        ]);

        return $user;
    }
}
