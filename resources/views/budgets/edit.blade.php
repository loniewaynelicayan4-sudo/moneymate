<x-layouts.app breadcrumb="Edit budget" title="Edit budget · MoneyMate">
    <div class="mx-auto max-w-[760px] space-y-6">
        <div>
            <a href="{{ route('budgets.index', ['month' => $budget->month->format('Y-m')]) }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                <x-icon name="arrow-left" class="size-4" /> Back to budgets
            </a>
            <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">Edit budget</h1>
            <p class="mt-1 text-[15px] text-ink-soft">Adjust the limit as your month changes.</p>
        </div>

        @if ($categories->isEmpty())
            <section class="card p-8 text-center">
                <p class="text-[15px] font-semibold text-ink">No other categories available</p>
                <p class="mt-1 text-[13px] text-ink-muted">You can still change the limit below.</p>
            </section>
        @endif

        @include('budgets._form', [
            'action' => route('budgets.update', $budget),
            'method' => 'PUT',
            'submitLabel' => 'Save changes',
        ])
    </div>
</x-layouts.app>
