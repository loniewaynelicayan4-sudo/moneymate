<x-layouts.app breadcrumb="Edit transaction" title="Edit transaction · MoneyMate">
    <div class="mx-auto max-w-[1560px] space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <a href="{{ route('transactions.index', ['month' => $transaction->occurred_on->format('Y-m')]) }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                    <x-icon name="arrow-left" class="size-4" /> Back to transactions
                </a>
                <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">Edit transaction</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Change the details, or remove it entirely.</p>
            </div>

            <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" data-confirm="Delete this transaction? This cannot be undone.">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-ghost text-danger">
                    <x-icon name="trash" class="size-4" /> Delete
                </button>
            </form>
        </div>

        @include('transactions._form', ['transaction' => $transaction])
    </div>
</x-layouts.app>
