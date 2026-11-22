<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Controllers\Concerns\ResolvesMonth;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    use ResolvesMonth;

    public function index(Request $request): View
    {
        $user = $request->user();
        $month = $this->resolveMonth($request->query('month'));

        return view('reports.index', [
            'month' => $month,
            'totals' => $user->totalsForMonth($month),
            'trend' => $user->trend($month),
            'breakdown' => $this->expenseBreakdown($user, $month),
            'setting' => $user->setting(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $user = $request->user();
        $month = $this->resolveMonth($request->query('month'));

        $transactions = $user->transactions()
            ->with('category')
            ->whereBetween('occurred_on', [
                $month->copy()->startOfMonth()->toDateString(),
                $month->copy()->endOfMonth()->toDateString(),
            ])
            ->orderBy('occurred_on')
            ->orderBy('id')
            ->get();

        $filename = 'moneymate-'.$month->format('Y-m').'.csv';

        return response()->streamDownload(function () use ($transactions, $month): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Date', 'Type', 'Category', 'Description', 'Amount', 'Currency']);

            foreach ($transactions as $transaction) {
                fputcsv($handle, [
                    $transaction->occurred_on->toDateString(),
                    $transaction->type->label(),
                    $transaction->category?->name ?? 'Uncategorized',
                    $this->neutralize((string) $transaction->description),
                    number_format((float) $transaction->amount, 2, '.', ''),
                    $transaction->currency,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Month', $month->format('F Y')]);
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * @return Collection<int, array{name: string, color: string, total: float, count: int, share: float}>
     */
    private function expenseBreakdown($user, $month): Collection
    {
        $rows = $user->transactions()
            ->ofType(TransactionType::Expense)
            ->whereBetween('occurred_on', [
                $month->copy()->startOfMonth()->toDateString(),
                $month->copy()->endOfMonth()->toDateString(),
            ])
            ->selectRaw('category_id, SUM(amount) as total, COUNT(*) as aggregate')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->get();

        $categories = Category::query()
            ->whereIn('id', $rows->pluck('category_id')->filter())
            ->get()
            ->keyBy('id');

        $grandTotal = (float) $rows->sum('total');

        return $rows->map(function ($row) use ($categories, $grandTotal): array {
            $category = $categories->get($row->category_id);
            $total = (float) $row->total;

            return [
                'name' => $category?->name ?? 'Uncategorized',
                'color' => $category?->color ?? '#A4B2C8',
                'total' => $total,
                'count' => (int) $row->aggregate,
                'share' => $grandTotal > 0 ? ($total / $grandTotal) * 100 : 0,
            ];
        });
    }

    /**
     * Prevent spreadsheet formula injection in exported cells.
     */
    private function neutralize(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }
}
