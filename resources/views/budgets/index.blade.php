<x-layouts.app breadcrumb="Budgets" title="Budgets · MoneyMate">
    @php
        $symbol = $setting->currencySymbol();
        $totalBudget = $rows->sum(fn (array $row): float => (float) $row['budget']->amount);
        $totalSpent = $rows->sum('spent');
        $totalRemaining = $totalBudget - $totalSpent;
    @endphp

    <div class="mx-auto max-w-[1100px] space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <h1 class="text-[32px] font-bold tracking-tight text-ink">Give every peso a plan.</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Monthly limits, with progress that keeps you honest.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <x-month-nav :month="$month" route="budgets.index" />
                <a href="{{ route('budgets.create', ['month' => $month->format('Y-m')]) }}" class="btn-primary">
                    <x-icon name="plus" class="size-4" /> New budget
                </a>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <x-stat-card label="Monthly limits" icon="calendar" tone="brand">
                <x-money :amount="$totalBudget" :symbol="$symbol" />
            </x-stat-card>
            <x-stat-card label="Spent so far" icon="transactions" tone="danger">
                <x-money :amount="$totalSpent" :symbol="$symbol" />
                <x-slot:meta>{{ $month->format('F Y') }}</x-slot:meta>
            </x-stat-card>
            <x-stat-card label="Remaining" icon="wallet" tone="success">
                <x-money :amount="$totalRemaining" :symbol="$symbol" />
            </x-stat-card>
        </div>

        @if ($rows->isEmpty())
            <section class="card p-12 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-brand-tint text-brand">
                    <x-icon name="calendar" class="size-6" />
                </span>
                <p class="mt-4 text-[15px] font-semibold text-ink">No budgets for {{ $month->format('F Y') }}</p>
                <p class="mt-1 text-[13px] text-ink-muted">Start with one category that usually surprises you.</p>
                <a href="{{ route('budgets.create', ['month' => $month->format('Y-m')]) }}" class="btn-primary mt-5">Create a budget</a>
            </section>
        @else
            <div class="grid gap-6 lg:grid-cols-2">
                @foreach ($rows as $row)
                    @php
                        $barClass = match ($row['status']) {
                            'over' => 'bg-danger',
                            'near' => 'bg-brand',
                            default => 'bg-success',
                        };
                        $statusClass = match ($row['status']) {
                            'over' => 'bg-danger-tint text-danger',
                            'near' => 'bg-brand-tint text-brand',
                            default => 'bg-success-tint text-success',
                        };
                        $statusLabel = match ($row['status']) {
                            'over' => 'Over limit',
                            'near' => 'Almost there',
                            default => 'On track',
                        };
                    @endphp

                    <section class="card p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <span class="size-3 rounded-full" style="background-color: {{ $row['budget']->category?->color ?: '#A4B2C8' }}"></span>
                                <div>
                                    <h2 class="text-[17px] font-bold text-ink">{{ $row['budget']->category?->name ?? 'Uncategorized' }}</h2>
                                    <p class="text-[13px] text-ink-muted">Monthly limit <x-money :amount="$row['budget']->amount" :symbol="$symbol" /></p>
                                </div>
                            </div>
                            <span class="chip {{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>

                        <div class="mt-6 flex items-end justify-between gap-4">
                            <p class="text-[28px] font-bold leading-none text-ink">
                                <x-money :amount="$row['spent']" :symbol="$symbol" />
                            </p>
                            <p class="text-[13px] text-ink-muted">
                                {{ number_format($row['percent'], 0) }}% of limit
                            </p>
                        </div>

                        <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-subtle" role="img" aria-label="{{ number_format($row['percent'], 0) }} percent of budget used">
                            <div class="h-full rounded-full {{ $barClass }}" style="width: {{ min($row['percent'], 100) }}%"></div>
                        </div>

                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4 text-[13px]">
                            <span class="{{ $row['remaining'] < 0 ? 'font-semibold text-danger' : 'text-ink-muted' }}">
                                @if ($row['remaining'] < 0)
                                    <x-money :amount="abs($row['remaining'])" :symbol="$symbol" /> over limit
                                @else
                                    <x-money :amount="$row['remaining']" :symbol="$symbol" /> left
                                @endif
                            </span>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('budgets.edit', $row['budget']) }}" class="btn-ghost px-3 py-2 text-[13px]">
                                    <x-icon name="pencil" class="size-4" /> Edit
                                </a>
                                <form method="POST" action="{{ route('budgets.destroy', $row['budget']) }}" data-confirm="Remove this budget? Your transactions will stay.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-ghost px-3 py-2 text-[13px] text-danger">
                                        <x-icon name="trash" class="size-4" /> Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
