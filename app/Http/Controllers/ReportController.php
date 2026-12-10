<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesMonth;
use App\Http\Requests\ExportTransactionsRequest;
use App\Models\Category;
use App\Models\User;
use Carbon\CarbonInterface;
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

    public function export(ExportTransactionsRequest $request): StreamedResponse
    {
        $user = $request->user();
        $range = $request->validated('range', 'month');

        [$start, $end, $periodLabel, $filename] = match ($range) {
            'all' => [null, null, 'All time', 'moneymate-all.csv'],
            'custom' => [
                $request->validated('from'),
                $request->validated('to'),
                $request->validated('from').' to '.$request->validated('to'),
                'moneymate-'.$request->validated('from').'-to-'.$request->validated('to').'.csv',
            ],
            default => $this->monthExportDetails($request->validated('month')),
        };

        $query = $user->transactions()
            ->with('category')
            ->when($start !== null, fn ($query) => $query->whereBetween('occurred_on', [$start, $end]))
            ->orderBy('occurred_on')
            ->orderBy('id');

        return response()->streamDownload(function () use ($query, $periodLabel): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            try {
                fputcsv($handle, ['Date', 'Type', 'Category', 'Description', 'Amount', 'Currency']);

                foreach ($query->lazy() as $transaction) {
                    fputcsv($handle, [
                        $transaction->occurred_on->toDateString(),
                        $transaction->type->label(),
                        $this->neutralize($transaction->category?->name ?? 'Uncategorized'),
                        $transaction->is_private
                            ? 'Private transaction'
                            : $this->neutralize((string) $transaction->description),
                        number_format((float) $transaction->amount, 2, '.', ''),
                        $transaction->currency,
                    ]);
                }

                fputcsv($handle, []);
                fputcsv($handle, ['Period', $periodLabel]);
            } finally {
                fclose($handle);
            }
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * @return array{0: string, 1: string, 2: string, 3: string}
     */
    private function monthExportDetails(?string $month): array
    {
        $resolved = $this->resolveMonth($month);
        $key = $resolved->format('Y-m');

        return [
            $resolved->copy()->startOfMonth()->toDateString(),
            $resolved->copy()->endOfMonth()->toDateString(),
            $resolved->format('F Y'),
            'moneymate-'.$key.'.csv',
        ];
    }

    /**
     * @return Collection<int, array{name: string, color: string, total: float, count: int, share: float}>
     */
    private function expenseBreakdown(User $user, CarbonInterface $month): Collection
    {
        $rows = $user->categoryTotalsForMonth($month);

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
     * Prevent spreadsheet formula injection in exported text cells.
     */
    private function neutralize(string $value): string
    {
        return preg_match('/^\s*[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }
}
