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
}
