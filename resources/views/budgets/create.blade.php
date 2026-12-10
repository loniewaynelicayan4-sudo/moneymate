<x-layouts.app breadcrumb="New budget" title="New budget · MoneyMate">
    <div class="mx-auto max-w-[760px] space-y-6">
        <div>
            <a href="{{ route('budgets.index', ['month' => $month->format('Y-m')]) }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                <x-icon name="arrow-left" class="size-4" /> Back to budgets
            </a>
            <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">Set a monthly limit</h1>
            <p class="mt-1 text-[15px] text-ink-soft">One budget per expense category, each month.</p>
        </div>

        @if ($categories->isEmpty())
            <section class="card p-8 text-center">
                <p class="text-[15px] font-semibold text-ink">No expense categories available</p>
                <p class="mt-1 text-[13px] text-ink-muted">Add a category first, or every category already has a budget this month.</p>
                <a href="{{ route('categories.create') }}" class="btn-primary mt-5">Create a category</a>
            </section>
        @else
            @include('budgets._form', [
                'action' => route('budgets.store'),
                'method' => 'POST',
                'submitLabel' => 'Create budget',
            ])
        @endif
    </div>
</x-layouts.app>
