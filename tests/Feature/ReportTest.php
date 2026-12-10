<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_page_shows_the_category_breakdown(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create(['name' => 'Food']);

        Transaction::factory()->for($user)->create([
            'category_id' => $category->id,
            'amount' => 250,
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Food')
            ->assertSee('250.00');
    }

    public function test_transactions_can_be_exported_as_csv(): void
    {
        $user = User::factory()->create();

        Transaction::factory()->for($user)->create([
            'description' => 'Campus lunch',
            'amount' => 180,
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('reports.export'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));

        $csv = $response->streamedContent();

        $this->assertStringContainsString('Campus lunch', $csv);
        $this->assertStringContainsString('180.00', $csv);
    }

    public function test_csv_export_neutralizes_formula_injection(): void
    {
        $user = User::factory()->create();

        Transaction::factory()->for($user)->create([
            'description' => '=SUM(A1:A2)',
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        $csv = $this->actingAs($user)->get(route('reports.export'))->streamedContent();

        $this->assertStringContainsString("'=SUM(A1:A2)", $csv);
    }

    public function test_csv_export_redacts_private_transaction_descriptions(): void
    {
        $user = User::factory()->create();

        Transaction::factory()->for($user)->create([
            'description' => 'Private campus lunch',
            'is_private' => true,
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        $csv = $this->actingAs($user)->get(route('reports.export'))->streamedContent();

        $this->assertStringNotContainsString('Private campus lunch', $csv);
        $this->assertStringContainsString('Private transaction', $csv);
    }

    public function test_csv_export_neutralizes_formula_injection_in_categories(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create(['name' => '@SUM(A1:A2)']);

        Transaction::factory()->for($user)->create([
            'category_id' => $category->id,
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        $csv = $this->actingAs($user)->get(route('reports.export'))->streamedContent();

        $this->assertStringContainsString("'@SUM(A1:A2)", $csv);
    }

    public function test_all_time_export_includes_every_month_and_only_the_users_transactions(): void
    {
        $user = User::factory()->create();

        Transaction::factory()->for($user)->create([
            'description' => 'Old allowance',
            'occurred_on' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(),
        ]);
        Transaction::factory()->for($user)->create([
            'description' => 'This month lunch',
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);
        Transaction::factory()->create([
            'description' => 'Someone elses data',
            'occurred_on' => now()->startOfMonth()->toDateString(),
        ]);

        $csv = $this->actingAs($user)
            ->get(route('reports.export', ['range' => 'all']))
            ->streamedContent();

        $this->assertStringContainsString('Old allowance', $csv);
        $this->assertStringContainsString('This month lunch', $csv);
        $this->assertStringNotContainsString('Someone elses data', $csv);
        $this->assertStringContainsString('All time', $csv);
    }

    public function test_custom_range_export_filters_by_date(): void
    {
        $user = User::factory()->create();

        Transaction::factory()->for($user)->create([
            'description' => 'Inside range',
            'occurred_on' => '2026-11-10',
        ]);
        Transaction::factory()->for($user)->create([
            'description' => 'Outside range',
            'occurred_on' => '2026-10-31',
        ]);

        $csv = $this->actingAs($user)
            ->get(route('reports.export', [
                'range' => 'custom',
                'from' => '2026-11-01',
                'to' => '2026-11-30',
            ]))
            ->streamedContent();

        $this->assertStringContainsString('Inside range', $csv);
        $this->assertStringNotContainsString('Outside range', $csv);
        $this->assertStringContainsString('2026-11-01 to 2026-11-30', $csv);
    }

    public function test_custom_range_requires_an_end_date_on_or_after_the_start_date(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('reports.export', [
                'range' => 'custom',
                'from' => '2026-11-30',
                'to' => '2026-11-01',
            ]))
            ->assertSessionHasErrors('to');
    }
}
