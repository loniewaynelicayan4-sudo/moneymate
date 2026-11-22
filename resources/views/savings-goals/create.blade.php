<x-layouts.app breadcrumb="New savings goal" title="New savings goal · MoneyMate">
    <div class="mx-auto max-w-[760px] space-y-6">
        <div>
            <a href="{{ route('savings-goals.index') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                <x-icon name="arrow-left" class="size-4" /> Back to savings goals
            </a>
            <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">Create a savings goal</h1>
        </div>

        @include('savings-goals._form', [
            'goal' => new App\Models\SavingsGoal(),
            'action' => route('savings-goals.store'),
            'method' => 'POST',
            'submitLabel' => 'Create goal',
        ])
    </div>
</x-layouts.app>
