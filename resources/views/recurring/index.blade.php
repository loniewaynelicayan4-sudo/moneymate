<x-layouts.app breadcrumb="Recurring transactions" title="Recurring transactions · MoneyMate">
    @php $symbol = $setting->currencySymbol(); @endphp

    <div class="mx-auto max-w-[1100px] space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-[32px] font-bold tracking-tight text-ink">Put repeats on autopilot.</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Rent, allowances, subscriptions — recorded for you on schedule.</p>
            </div>
            <a href="{{ route('recurring.create') }}" class="btn-primary">
                <x-icon name="plus" class="size-4" /> New rule
            </a>
        </div>

        @if ($recurring->isEmpty())
            <section class="card p-12 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-brand-tint text-brand">
                    <x-icon name="transactions" class="size-6" />
                </span>
                <p class="mt-4 text-[15px] font-semibold text-ink">No recurring transactions yet</p>
                <p class="mt-1 text-[13px] text-ink-muted">Create a rule and MoneyMate will post it automatically.</p>
            </section>
        @else
            <section class="card divide-y divide-line p-0">
                @foreach ($recurring as $rule)
                    <article class="flex flex-wrap items-center justify-between gap-4 p-5">
                        <div>
                            <p class="text-[15px] font-bold text-ink">{{ $rule->description ?: $rule->type->label() }}</p>
                            <p class="text-[13px] text-ink-muted">
                                <x-money :amount="$rule->amount" :symbol="$symbol" /> · {{ $rule->frequency->label() }} · next {{ $rule->next_run_on->format('M d, Y') }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="chip {{ $rule->is_active ? 'bg-success-tint text-success' : 'bg-subtle text-ink-muted' }}">
                                {{ $rule->is_active ? 'Active' : 'Paused' }}
                            </span>
                            <a href="{{ route('recurring.edit', $rule) }}" class="btn-ghost px-3 py-2 text-[13px]">Edit</a>
                            <form method="POST" action="{{ route('recurring.destroy', $rule) }}" data-confirm="Remove this recurring rule?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-ghost px-3 py-2 text-[13px] text-danger">Remove</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </section>
        @endif
    </div>
</x-layouts.app>
