<?php

namespace App\Http\Controllers;

use App\Enums\RecurrenceFrequency;
use App\Enums\TransactionType;
use App\Http\Requests\StoreRecurringTransactionRequest;
use App\Http\Requests\UpdateRecurringTransactionRequest;
use App\Models\Category;
use App\Models\RecurringTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RecurringTransactionController extends Controller
{
    public function index(Request $request): View
    {
        return view('recurring.index', [
            'recurring' => $request->user()->recurringTransactions()
                ->with('category')
                ->orderBy('next_run_on')
                ->get(),
            'setting' => $request->user()->setting(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('recurring.create', [
            'recurring' => new RecurringTransaction([
                'next_run_on' => now()->toDateString(),
                'is_active' => true,
            ]),
            'categories' => Category::query()->availableTo($request->user())->orderBy('name')->get(),
            'frequencies' => RecurrenceFrequency::cases(),
            'types' => TransactionType::cases(),
            'setting' => $request->user()->setting(),
        ]);
    }

    public function store(StoreRecurringTransactionRequest $request): RedirectResponse
    {
        $request->user()->recurringTransactions()->create([
            ...$request->validated(),
            'currency' => $request->user()->setting()->default_currency,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('recurring.index')->with('status', 'Recurring transaction created.');
    }

    public function edit(Request $request, RecurringTransaction $recurringTransaction): View
    {
        Gate::authorize('update', $recurringTransaction);

        return view('recurring.edit', [
            'recurring' => $recurringTransaction,
            'categories' => Category::query()->availableTo($request->user())->orderBy('name')->get(),
            'frequencies' => RecurrenceFrequency::cases(),
            'types' => TransactionType::cases(),
            'setting' => $request->user()->setting(),
        ]);
    }

    public function update(UpdateRecurringTransactionRequest $request, RecurringTransaction $recurringTransaction): RedirectResponse
    {
        Gate::authorize('update', $recurringTransaction);

        $recurringTransaction->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('recurring.index')->with('status', 'Recurring transaction updated.');
    }

    public function destroy(RecurringTransaction $recurringTransaction): RedirectResponse
    {
        Gate::authorize('delete', $recurringTransaction);

        $recurringTransaction->delete();

        return redirect()->route('recurring.index')->with('status', 'Recurring transaction removed.');
    }
}
