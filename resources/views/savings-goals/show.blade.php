<x-layouts.app breadcrumb="Savings goal" title="{{ $goal->name }} · MoneyMate">
    @php $symbol = $setting->currencySymbol(); @endphp

    <div class="mx-auto max-w-[900px] space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <a href="{{ route('savings-goals.index') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                    <x-icon name="arrow-left" class="size-4" /> All savings goals
                </a>
                <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">{{ $goal->name }}</h1>
                <p class="mt-1 text-[15px] text-ink-soft">{{ $goal->description ?: 'Every contribution gets you closer.' }}</p>
            </div>
            <a href="{{ route('savings-goals.edit', $goal) }}" class="btn-ghost">Edit goal</a>
        </div>

        <section class="card p-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-[13px] font-semibold text-ink-soft">Saved so far</p>
                    <p class="mt-1 text-[32px] font-bold leading-none text-ink"><x-money :amount="$goal->saved_amount" :symbol="$symbol" /></p>
                </div>
                <p class="text-[14px] text-ink-muted">Target <x-money :amount="$goal->target_amount" :symbol="$symbol" /></p>
            </div>

            <div class="mt-5 h-3 overflow-hidden rounded-full bg-subtle" role="img" aria-label="{{ $goal->progressPercentage() }} percent saved">
                <div class="h-full rounded-full bg-success" style="width: {{ $goal->progressPercentage() }}%"></div>
            </div>
            <p class="mt-2 text-[13px] text-ink-muted">
                {{ $goal->progressPercentage() }}% complete · <x-money :amount="$goal->remainingAmount()" :symbol="$symbol" /> to go
            </p>

            <form method="POST" action="{{ route('savings-goals.contribute', $goal) }}" class="mt-6 grid gap-4 border-t border-line pt-6 sm:grid-cols-[1fr_1fr_2fr_auto]">
                @csrf
                <div>
                    <label for="amount" class="label">Amount</label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0.01" required class="field @error('amount') field-error @enderror" placeholder="0.00">
                    @error('amount')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="contributed_on" class="label">Date</label>
                    <input id="contributed_on" name="contributed_on" type="date" value="{{ old('contributed_on', now()->toDateString()) }}" required class="field @error('contributed_on') field-error @enderror">
                    @error('contributed_on')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="note" class="label">Note (optional)</label>
                    <input id="note" name="note" type="text" maxlength="200" class="field @error('note') field-error @enderror">
                    @error('note')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary w-full">Add contribution</button>
                </div>
            </form>
        </section>

        <section class="card p-6">
            <h2 class="text-[17px] font-bold text-ink">Contribution history</h2>
            @forelse ($goal->contributions as $contribution)
                <div class="mt-4 flex items-center justify-between border-t border-line pt-4">
                    <div>
                        <p class="text-[14px] font-semibold text-ink">{{ $contribution->contributed_on->format('M d, Y') }}</p>
                        <p class="text-[13px] text-ink-muted">{{ $contribution->note ?: 'Savings contribution' }}</p>
                    </div>
                    <p class="text-[14px] font-bold text-success">+<x-money :amount="$contribution->amount" :symbol="$symbol" /></p>
                </div>
            @empty
                <p class="mt-3 text-[13px] text-ink-muted">No contributions recorded yet.</p>
            @endforelse
        </section>
    </div>
</x-layouts.app>
