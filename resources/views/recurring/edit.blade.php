<x-layouts.app breadcrumb="Edit recurring transaction" title="Edit recurring transaction · MoneyMate">
    <div class="mx-auto max-w-[760px] space-y-6">
        <div>
            <a href="{{ route('recurring.index') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                <x-icon name="arrow-left" class="size-4" /> Back to recurring transactions
            </a>
            <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">Edit recurring rule</h1>
        </div>

        @include('recurring._form', [
            'action' => route('recurring.update', $recurring),
            'method' => 'PUT',
            'submitLabel' => 'Save changes',
        ])
    </div>
</x-layouts.app>
