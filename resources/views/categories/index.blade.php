<x-layouts.app breadcrumb="Categories" title="Categories · MoneyMate">
    <div class="mx-auto max-w-[1100px] space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-[32px] font-bold tracking-tight text-ink">Your categories</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Name the things you earn and spend on in your own words.</p>
            </div>
            <a href="{{ route('categories.create') }}" class="btn-primary">
                <x-icon name="plus" class="size-4" /> New category
            </a>
        </div>

        @if ($categories->isEmpty())
            <section class="card p-12 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-brand-tint text-brand">
                    <x-icon name="filter" class="size-6" />
                </span>
                <p class="mt-4 text-[15px] font-semibold text-ink">No custom categories yet</p>
                <p class="mt-1 text-[13px] text-ink-muted">The shared defaults still work, but your own categories make reports feel like yours.</p>
                <a href="{{ route('categories.create') }}" class="btn-primary mt-5">Create a category</a>
            </section>
        @else
            <section class="card divide-y divide-line px-6">
                @foreach ($categories as $category)
                    <div class="flex flex-wrap items-center gap-4 py-5">
                        <span class="size-3 shrink-0 rounded-full" style="background-color: {{ $category->color ?: '#A4B2C8' }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-[15px] font-semibold text-ink">{{ $category->name }}</p>
                            <p class="text-[13px] text-ink-muted">
                                {{ $category->type->label() }} ·
                                {{ $category->transactions_count ?? 0 }} {{ Str::plural('transaction', $category->transactions_count ?? 0) }}
                            </p>
                        </div>
                        <span class="chip {{ $category->type->isIncome() ? 'bg-success-tint text-success' : 'bg-danger-tint text-danger' }}">
                            {{ $category->type->label() }}
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('categories.edit', $category) }}" class="btn-ghost px-3 py-2 text-[13px]">
                                <x-icon name="pencil" class="size-4" /> Edit
                            </a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}" data-confirm="Delete this category? Existing transactions will become uncategorized.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-ghost px-3 py-2 text-[13px] text-danger">
                                    <x-icon name="trash" class="size-4" /> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </section>
        @endif

        <p class="text-[13px] text-ink-muted">
            Shared default categories are always available in the transaction form and cannot be edited here.
        </p>
    </div>
</x-layouts.app>
