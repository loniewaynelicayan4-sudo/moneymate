<x-layouts.app breadcrumb="Savings goals" title="Savings goals · MoneyMate">
    @php $symbol = $setting->currencySymbol(); @endphp

    <div class="mx-auto max-w-[1100px] space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-[32px] font-bold tracking-tight text-ink">Save with a destination.</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Track every contribution toward the things you actually want.</p>
            </div>
            <a href="{{ route('savings-goals.create') }}" class="btn-primary">
                <x-icon name="plus" class="size-4" /> New goal
            </a>
        </div>

        @if ($goals->isEmpty())
            <section class="card p-12 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-brand-tint text-brand">
                    <x-icon name="wallet" class="size-6" />
                </span>
                <p class="mt-4 text-[15px] font-semibold text-ink">No savings goals yet</p>
                <p class="mt-1 text-[13px] text-ink-muted">Pick something worth saving for and set your target.</p>
            </section>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($goals as $goal)
                    <a href="{{ route('savings-goals.show', $goal) }}" class="card block p-6 transition hover:-translate-y-0.5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="text-[17px] font-bold text-ink">{{ $goal->name }}</h2>
                                <p class="text-[13px] text-ink-muted">
                                    @if ($goal->target_date)
                                        Target {{ $goal->target_date->format('M d, Y') }}
                                    @else
                                        No target date
                                    @endif
                                </p>
                            </div>
                            <span class="chip {{ $goal->is_completed ? 'bg-success-tint text-success' : 'bg-brand-tint text-brand' }}">
                                {{ $goal->is_completed ? 'Reached' : $goal->progressPercentage().'%' }}
                            </span>
                        </div>

                        <p class="mt-5 text-[26px] font-bold leading-none text-ink">
                            <x-money :amount="$goal->saved_amount" :symbol="$symbol" />
                        </p>
                        <p class="mt-1 text-[13px] text-ink-muted">of <x-money :amount="$goal->target_amount" :symbol="$symbol" /></p>

                        <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-subtle" role="img" aria-label="{{ $goal->progressPercentage() }} percent saved">
                            <div class="h-full rounded-full bg-success" style="width: {{ $goal->progressPercentage() }}%"></div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
