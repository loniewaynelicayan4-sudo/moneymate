<x-layouts.app breadcrumb="Reports" title="Reports · MoneyMate">
    @php
        $symbol = $setting->currencySymbol();
        $doughnutConfig = [
            'type' => 'doughnut',
            'data' => [
                'labels' => $breakdown->pluck('name')->all(),
                'datasets' => [[
                    'data' => $breakdown->pluck('total')->all(),
                    'backgroundColor' => $breakdown->pluck('color')->all(),
                    'borderWidth' => 0,
                    'hoverOffset' => 4,
                ]],
            ],
            'options' => ['cutout' => '68%'],
        ];
        $trendConfig = [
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
                <h1 class="text-[32px] font-bold tracking-tight text-ink">Make your spending tell a story.</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Where the money went, and what it bought you.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <x-month-nav :month="$month" route="reports.index" />
                <a href="{{ route('reports.export', ['month' => $month->format('Y-m')]) }}" download class="btn-ghost">
                    <x-icon name="download" class="size-4" />
                    Export month
                </a>
                <a href="{{ route('reports.export', ['range' => 'all']) }}" download class="btn-ghost">
                    <x-icon name="download" class="size-4" />
                    Export all
                </a>
                <details class="relative">
                    <summary class="btn-ghost cursor-pointer list-none">Custom range</summary>
                    <form method="GET" action="{{ route('reports.export') }}" class="absolute right-0 top-[calc(100%+8px)] z-20 w-72 space-y-4 rounded-2xl border border-line bg-surface p-4 shadow-xl">
                        <input type="hidden" name="range" value="custom">
                        <div>
                            <label for="export-from" class="label">From</label>
                            <input id="export-from" name="from" type="date" required class="field">
                        </div>
                        <div>
                            <label for="export-to" class="label">To</label>
                            <input id="export-to" name="to" type="date" required class="field">
                        </div>
                        <button type="submit" class="btn-primary w-full">Download CSV</button>
                    </form>
                </details>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            <x-stat-card label="Income" icon="trending-up" tone="success">
                <x-money :amount="$totals['income']" :symbol="$symbol" />
                <x-slot:meta>{{ $totals['income_count'] }} {{ Str::plural('transaction', $totals['income_count']) }}</x-slot:meta>
            </x-stat-card>

            <x-stat-card label="Expenses" icon="transactions" tone="danger">
                <x-money :amount="$totals['expenses']" :symbol="$symbol" />
                <x-slot:meta>{{ $totals['expense_count'] }} {{ Str::plural('transaction', $totals['expense_count']) }}</x-slot:meta>
            </x-stat-card>

            <x-stat-card label="Net cash flow" icon="wallet" tone="brand">
                <span class="{{ $totals['net'] < 0 ? 'text-danger' : 'text-ink' }}"><x-money :amount="$totals['net']" :symbol="$symbol" signed /></span>
                <x-slot:meta>
                    {{ $totals['savings_rate'] === null ? 'No income recorded' : number_format($totals['savings_rate'], 1).'% of income saved' }}
                </x-slot:meta>
            </x-stat-card>
        </div>

        <div class="grid gap-6 xl:grid-cols-5">
            <section class="card p-6 xl:col-span-2">
                <h2 class="text-xl font-bold text-ink">Spending by category</h2>
                <p class="mt-1 text-[13px] text-ink-muted">{{ $month->format('F Y') }}</p>

                @if ($breakdown->isEmpty())
                    <div class="py-16 text-center">
                        <span class="mx-auto grid size-12 place-items-center rounded-full bg-subtle text-ink-muted">
                            <x-icon name="reports" class="size-6" />
                        </span>
                        <p class="mt-3 text-[15px] font-semibold text-ink">No expenses to chart</p>
                        <p class="mt-1 text-[13px] text-ink-muted">Log an expense and this fills in.</p>
                    </div>
                @else
                    <div class="mt-6 h-[280px]">
                        <canvas
                            role="img"
                            aria-label="Spending by category for {{ $month->format('F Y') }}"
                            aria-describedby="spending-chart-data"
                            data-chart-config="{{ json_encode($doughnutConfig, JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                            data-currency-symbol="{{ $symbol }}"
                        ></canvas>
                    </div>

                    <table id="spending-chart-data" class="sr-only">
                        <caption>Spending by category for {{ $month->format('F Y') }}</caption>
                        <thead>
                            <tr><th scope="col">Category</th><th scope="col">Amount</th><th scope="col">Share</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($breakdown as $row)
                                <tr>
                                    <th scope="row">{{ $row['name'] }}</th>
                                    <td>{{ $symbol }}{{ number_format($row['total'], 2) }}</td>
                                    <td>{{ number_format($row['share'], 1) }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>

            <section class="card p-6 xl:col-span-3">
                <h2 class="text-xl font-bold text-ink">Cash flow · last 6 months</h2>
                <p class="mt-1 text-[13px] text-ink-muted">Income and expenses side by side.</p>

                <div class="mt-6 h-[280px]">
                    <canvas
                        role="img"
                        aria-label="Income and expenses over the last six months"
                        aria-describedby="reports-cash-flow-data"
                        data-chart-config="{{ json_encode($trendConfig, JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                        data-currency-symbol="{{ $symbol }}"
                    ></canvas>
                </div>

                <table id="reports-cash-flow-data" class="sr-only">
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

        <section class="card p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-bold text-ink">Category breakdown</h2>
                <span class="text-[13px] text-ink-muted">{{ $breakdown->count() }} {{ Str::plural('category', $breakdown->count()) }}</span>
            </div>

            @if ($breakdown->isEmpty())
                <p class="mt-6 text-[13px] text-ink-muted">Nothing to break down yet for {{ $month->format('F Y') }}.</p>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($breakdown as $row)
                        <div>
                            <div class="flex items-center justify-between gap-4 text-[13px]">
                                <span class="flex items-center gap-2 font-semibold text-ink">
                                    <span class="size-2.5 rounded-full" style="background-color: {{ $row['color'] }}"></span>
                                    {{ $row['name'] }}
                                    <span class="font-normal text-ink-muted">· {{ $row['count'] }} {{ Str::plural('transaction', $row['count']) }}</span>
                                </span>
                                <span class="font-semibold text-ink">
                                    <x-money :amount="$row['total']" :symbol="$symbol" />
                                    <span class="ml-2 font-normal text-ink-muted">{{ number_format($row['share'], 1) }}%</span>
                                </span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-subtle">
                                <div class="h-full rounded-full" style="width: {{ max($row['share'], 2) }}%; background-color: {{ $row['color'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
