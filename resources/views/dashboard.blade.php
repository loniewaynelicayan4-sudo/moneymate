<x-layouts.app breadcrumb="Dashboard" title="Dashboard · MoneyMate" :showSplash="$showSplash ?? false" :splashMessage="$splashMessage ?? null">
    @php
        $symbol = $setting->currencySymbol();
        $chartConfig = [
            'type' => 'bar',
            'data' => [
                'labels' => collect($trend)->pluck('label')->all(),
                'datasets' => [
                    [
                        'label' => 'Income',
                        'data' => collect($trend)->pluck('income')->all(),
                        'backgroundColor' => '#4778F5',
                        'borderRadius' => 8,
                        'maxBarThickness' => 28,
                    ],
                    [
                        'label' => 'Expenses',
                        'data' => collect($trend)->pluck('expenses')->all(),
                        'backgroundColor' => '#E35D6A',
                        'borderRadius' => 8,
                        'maxBarThickness' => 28,
                    ],
                ],
            ],
            'options' => ['plugins' => ['legend' => ['display' => true, 'position' => 'top', 'align' => 'end']]],
        ];
    @endphp

    <div class="mx-auto max-w-[1560px] space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <h1 class="text-[32px] font-bold tracking-tight text-ink">A clearer view of your money.</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Welcome back, {{ str(auth()->user()->name)->before(' ') }}. Here is where you stand this month.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <x-month-nav :month="$month" route="dashboard" />
                <a href="{{ route('transactions.create') }}" class="btn-primary">
                    <x-icon name="plus" class="size-4" />
                    Add transaction
                </a>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            <x-stat-card label="Current Balance" icon="wallet" tone="brand">
                <x-money :amount="$totals['balance']" :symbol="$symbol" />
                <x-slot:meta>
                    Includes <x-money :amount="$setting->opening_balance" :symbol="$symbol" /> opening balance
                </x-slot:meta>
            </x-stat-card>

            <x-stat-card label="Total Income" icon="trending-up" tone="success">
                <x-money :amount="$totals['income']" :symbol="$symbol" />
                <x-slot:meta>
                    {{ $totals['income_count'] }} {{ Str::plural('income transaction', $totals['income_count']) }} · {{ $month->format('F') }}
                </x-slot:meta>
            </x-stat-card>

            <x-stat-card label="Total Expenses" icon="transactions" tone="danger">
                <x-money :amount="$totals['expenses']" :symbol="$symbol" />
                <x-slot:meta>
                    {{ $totals['expense_count'] }} {{ Str::plural('expense transaction', $totals['expense_count']) }} · {{ $month->format('F') }}
                </x-slot:meta>
            </x-stat-card>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <section class="card p-6 xl:col-span-2">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-xl font-bold text-ink">Recent transactions</h2>
                    <a href="{{ route('transactions.index', ['month' => $month->format('Y-m')]) }}" class="text-[13px] font-semibold text-brand hover:underline">View all transactions →</a>
                </div>

                <div class="mt-5 divide-y divide-line">
                    @forelse ($recent as $transaction)
                        <div class="flex items-center gap-4 py-4">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-subtle text-ink-soft">
                                <x-icon :name="$transaction->type->isIncome() ? 'trending-up' : 'transactions'" class="size-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[15px] font-semibold text-ink">{{ $transaction->description ?: 'Untitled transaction' }}</p>
                                <p class="text-[13px] text-ink-muted">{{ $setting->formattedDate($transaction->occurred_on) }} · {{ $transaction->category?->name ?? 'Uncategorized' }}</p>
                            </div>
                            <x-money
                                :amount="$transaction->type->isIncome() ? $transaction->amount : -$transaction->amount"
                                :symbol="$symbol"
                                signed
                                class="shrink-0 text-[15px] font-semibold {{ $transaction->type->isIncome() ? 'text-success' : 'text-danger' }}"
                            />
                        </div>
                    @empty
                        <div class="py-12 text-center">
                            <span class="mx-auto grid size-12 place-items-center rounded-full bg-subtle text-ink-muted">
                                <x-icon name="transactions" class="size-6" />
                            </span>
                            <p class="mt-3 text-[15px] font-semibold text-ink">Nothing logged this month</p>
                            <p class="mt-1 text-[13px] text-ink-muted">Your first transaction takes about ten seconds.</p>
                            <a href="{{ route('transactions.create') }}" class="btn-primary mt-5">Add transaction</a>
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="card flex flex-col justify-between p-6">
                <div>
                    <h2 class="text-sm font-semibold text-ink-soft">Net cash flow this month</h2>
                    <p class="mt-3 text-[32px] font-bold leading-none tracking-tight {{ $totals['net'] < 0 ? 'text-danger' : 'text-ink' }}">
                        <x-money :amount="$totals['net']" :symbol="$symbol" signed />
                    </p>
                    <p class="mt-2 text-[13px] text-ink-muted">
                        {{ $month->format('F') }} · income minus expenses
                    </p>
                </div>

                <div class="mt-6 space-y-3 border-t border-line pt-5 text-[13px]">
                    <div class="flex items-center justify-between">
                        <span class="text-ink-soft">Savings rate</span>
                        <span class="chip {{ ($totals['savings_rate'] ?? 0) >= 0 ? 'bg-success-tint text-success' : 'bg-danger-tint text-danger' }}">
                            {{ $totals['savings_rate'] === null ? 'No income yet' : number_format($totals['savings_rate'], 1).'% saved' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-ink-soft">Opening balance</span>
                        <span class="font-semibold text-ink"><x-money :amount="$setting->opening_balance" :symbol="$symbol" /></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-ink-soft">Current balance</span>
                        <span class="font-semibold text-ink"><x-money :amount="$totals['balance']" :symbol="$symbol" /></span>
                    </div>
                </div>
            </section>
        </div>

        <section class="card p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-ink">Cash flow · last 6 months</h2>
                    <p class="mt-1 text-[13px] text-ink-muted">Income against expenses, month by month.</p>
                </div>
                <a href="{{ route('reports.index', ['month' => $month->format('Y-m')]) }}" class="text-[13px] font-semibold text-brand hover:underline">Open reports →</a>
            </div>

            <div class="mt-6 h-[280px]">
                <canvas
                    role="img"
                    aria-label="Income and expenses over the last six months"
                    aria-describedby="cash-flow-chart-data"
                    data-chart-config="{{ json_encode($chartConfig, JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                    data-currency-symbol="{{ $symbol }}"
                ></canvas>
            </div>

            <table id="cash-flow-chart-data" class="sr-only">
                <caption>Income and expenses over the last six months</caption>
                <thead>
                    <tr><th scope="col">Month</th><th scope="col">Income</th><th scope="col">Expenses</th></tr>
                </thead>
                <tbody>
                    @foreach ($trend as $point)
                        <tr>
                            <th scope="row">{{ $point['label'] }}</th>
                            <td>{{ $symbol }}{{ number_format($point['income'], 2) }}</td>
                            <td>{{ $symbol }}{{ number_format($point['expenses'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
</x-layouts.app>
