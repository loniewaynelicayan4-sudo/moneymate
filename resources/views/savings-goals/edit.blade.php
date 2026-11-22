<x-layouts.app breadcrumb="Edit savings goal" title="Edit savings goal · MoneyMate">
    <div class="mx-auto max-w-[760px] space-y-6">
        <div>
            <a href="{{ route('savings-goals.show', $goal) }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                <x-icon name="arrow-left" class="size-4" /> Back to goal
            </a>
            <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">Edit savings goal</h1>
        </div>

        @include('savings-goals._form', [
            'action' => route('savings-goals.update', $goal),
            'method' => 'PUT',
            'submitLabel' => 'Save changes',
        ])
    </div>
</x-layouts.app>
