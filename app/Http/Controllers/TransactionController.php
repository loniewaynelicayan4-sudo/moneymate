<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Controllers\Concerns\ResolvesMonth;
use App\Http\Requests\StoreTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TransactionController extends Controller
{
    use ResolvesMonth;

    public function index(Request $request): View
    {
        $user = $request->user();
        $month = $this->resolveMonth($request->query('month'));
        $start = $month->copy()->startOfMonth()->toDateString();
        $end = $month->copy()->endOfMonth()->toDateString();

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'category' => $request->integer('category'),
            'type' => (string) $request->query('type', ''),
        ];

        $transactions = $user->transactions()
            ->with('category')
            ->whereBetween('occurred_on', [$start, $end])
            ->when($filters['q'] !== '', fn ($query) => $query->where('description', 'like', '%'.$filters['q'].'%'))
            ->when($filters['category'] > 0, fn ($query) => $query->where('category_id', $filters['category']))
            ->when(in_array($filters['type'], TransactionType::values(), true), fn ($query) => $query->where('type', $filters['type']))
            ->latest('occurred_on')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('transactions.index', [
            'month' => $month,
            'transactions' => $transactions,
            'totals' => $user->totalsForMonth($month),
            'categories' => Category::query()->availableTo($user)->orderBy('name')->get(),
            'filters' => $filters,
            'setting' => $user->setting(),
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        return view('transactions.create', [
            'categories' => Category::query()->availableTo($user)->orderBy('name')->get(),
            'setting' => $user->setting(),
            'defaultDate' => now()->toDateString(),
            'currentBalance' => $user->balanceAsOf(now()),
        ]);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $transaction = $request->user()->transactions()->create([
            ...$request->validated(),
            'currency' => $request->user()->setting()->default_currency,
            'is_private' => $request->boolean('is_private'),
        ]);

        return redirect()
            ->route('transactions.index', ['month' => $transaction->occurred_on->format('Y-m')])
            ->with('status', 'Transaction saved.')
            ->with('highlight', $transaction->id);
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        Gate::authorize('update', $transaction);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => Category::query()->availableTo($request->user())->orderBy('name')->get(),
            'setting' => $request->user()->setting(),
            'currentBalance' => $request->user()->balanceAsOf(now()),
        ]);
    }

    public function update(StoreTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        Gate::authorize('update', $transaction);

        $transaction->update([
            ...$request->validated(),
            'is_private' => $request->boolean('is_private'),
        ]);

        return redirect()
            ->route('transactions.index', ['month' => $transaction->occurred_on->format('Y-m')])
            ->with('status', 'Transaction updated.')
            ->with('highlight', $transaction->id);
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('status', 'Transaction deleted.');
    }
}
