<x-layouts.app breadcrumb="Add transaction" title="Add transaction · MoneyMate">
    <div class="mx-auto max-w-[1560px] space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                    <x-icon name="arrow-left" class="size-4" /> Back to Dashboard
                </a>
                <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">Add a transaction</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Log it while it is fresh. Future you will be grateful.</p>
            </div>
        </div>

        @include('transactions._form', ['transaction' => null])
    </div>
</x-layouts.app>
