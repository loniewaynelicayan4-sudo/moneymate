<x-layouts.app breadcrumb="Transactions" title="Transactions · MoneyMate">
    @php
        $symbol = $setting->currencySymbol();
    @endphp

    <div class="mx-auto max-w-[1560px] space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <h1 class="text-[32px] font-bold tracking-tight text-ink">Your money, in the details.</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Every peso accounted for, {{ $month->format('F Y') }}.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <x-month-nav :month="$month" route="transactions.index" />
                <a href="{{ route('transactions.create') }}" class="btn-primary">
                    <x-icon name="plus" class="size-4" />
                    Add transaction
                </a>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="card p-5">
                <p class="text-[13px] font-semibold text-ink-soft">{{ $month->format('F') }} income</p>
                <p class="mt-2 text-2xl font-bold text-success"><x-money :amount="$totals['income']" :symbol="$symbol" /></p>
                <p class="mt-1 text-[12px] text-ink-muted">{{ $totals['income_count'] }} {{ Str::plural('transaction', $totals['income_count']) }}</p>
            </div>
            <div class="card p-5">
                <p class="text-[13px] font-semibold text-ink-soft">{{ $month->format('F') }} expenses</p>
                <p class="mt-2 text-2xl font-bold text-danger"><x-money :amount="$totals['expenses']" :symbol="$symbol" /></p>
                <p class="mt-1 text-[12px] text-ink-muted">{{ $totals['expense_count'] }} {{ Str::plural('transaction', $totals['expense_count']) }}</p>
            </div>
            <div class="card p-5">
                <p class="text-[13px] font-semibold text-ink-soft">Net cash flow</p>
                <p class="mt-2 text-2xl font-bold {{ $totals['net'] < 0 ? 'text-danger' : 'text-ink' }}"><x-money :amount="$totals['net']" :symbol="$symbol" signed /></p>
                <p class="mt-1 text-[12px] text-ink-muted">Income minus expenses</p>
            </div>
        </div>

        <section class="card p-6">
            <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-col gap-3 xl:flex-row xl:items-center">
                <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">

                <div class="relative flex-1">
                    <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-ink-muted" />
                    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search transactions..." class="field pl-11">
                </div>

                <select name="category" class="field xl:w-[200px]">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($filters['category'] === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>

                <select name="type" class="field xl:w-[160px]">
                    <option value="">All types</option>
                    <option value="income" @selected($filters['type'] === 'income')>Income</option>
                    <option value="expense" @selected($filters['type'] === 'expense')>Expense</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="btn-primary">Filter</button>
                    <a href="{{ route('transactions.index', ['month' => $month->format('Y-m')]) }}" class="btn-ghost">Reset</a>
                </div>
            </form>

            <div class="mt-6 overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-line text-[12px] font-semibold uppercase tracking-wider text-ink-muted">
                            <th scope="col" class="pb-3 pr-4">Date</th>
                            <th scope="col" class="pb-3 pr-4">Description</th>
                            <th scope="col" class="pb-3 pr-4">Category</th>
                            <th scope="col" class="pb-3 pr-4">Type</th>
                            <th scope="col" class="pb-3 pr-4 text-right">Amount</th>
                            <th scope="col" class="pb-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr class="border-b border-line/70 align-middle {{ session('highlight') === $transaction->id ? 'bg-brand-tint/50' : '' }}">
                                <td class="whitespace-nowrap py-4 pr-4 text-[13px] text-ink-soft">{{ $setting->formattedDate($transaction->occurred_on) }}</td>
                                <td class="py-4 pr-4">
                                    <span class="text-[15px] font-semibold text-ink">{{ $transaction->description ?: 'Untitled transaction' }}</span>
                                    @if ($transaction->is_private)
                                        <span class="ml-2 inline-flex items-center gap-1 text-[11px] font-medium text-ink-muted">
                                            <x-icon name="lock" class="size-3" /> private
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 pr-4">
                                    <span class="inline-flex items-center gap-2 text-[13px] text-ink-soft">
                                        <span class="size-2 rounded-full" style="background-color: {{ $transaction->category?->color ?? '#A4B2C8' }}"></span>
                                        {{ $transaction->category?->name ?? 'Uncategorized' }}
                                    </span>
                                </td>
                                <td class="py-4 pr-4">
                                    <span class="chip {{ $transaction->type->isIncome() ? 'bg-success-tint text-success' : 'bg-danger-tint text-danger' }}">
                                        {{ $transaction->type->label() }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap py-4 pr-4 text-right text-[15px] font-semibold {{ $transaction->type->isIncome() ? 'text-success' : 'text-danger' }}">
                                    <x-money :amount="$transaction->type->isIncome() ? $transaction->amount : -$transaction->amount" :symbol="$symbol" signed />
                                </td>
                                <td class="py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('transactions.edit', $transaction) }}" class="grid size-9 place-items-center rounded-lg text-ink-muted transition hover:bg-subtle hover:text-ink" aria-label="Edit transaction">
                                            <x-icon name="pencil" class="size-4" />
                                        </a>
                                        <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" data-confirm="Delete this transaction? This cannot be undone.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="grid size-9 place-items-center rounded-lg text-ink-muted transition hover:bg-danger-tint hover:text-danger" aria-label="Delete transaction">
                                                <x-icon name="trash" class="size-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-14 text-center">
                                    <span class="mx-auto grid size-12 place-items-center rounded-full bg-subtle text-ink-muted">
                                        <x-icon name="search" class="size-6" />
                                    </span>
                                    <p class="mt-3 text-[15px] font-semibold text-ink">No transactions found</p>
                                    <p class="mt-1 text-[13px] text-ink-muted">
                                        @if ($filters['q'] !== '' || $filters['category'] > 0 || $filters['type'] !== '')
                                            Try clearing the filters, or add a transaction for this month.
                                        @else
                                            This month is a blank page. Add your first transaction.
                                        @endif
                                    </p>
                                    <a href="{{ route('transactions.create') }}" class="btn-primary mt-5">Add transaction</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="mt-6 border-t border-line pt-4">
                    {{ $transactions->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
