<x-layouts.app breadcrumb="New category" title="New category · MoneyMate">
    <div class="mx-auto max-w-[760px] space-y-6">
        <div>
            <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                <x-icon name="arrow-left" class="size-4" /> Back to categories
            </a>
            <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">Create a category</h1>
            <p class="mt-1 text-[15px] text-ink-soft">Keep it short and recognizable, like “Rent” or “Load”.</p>
        </div>

        @include('categories._form', [
            'action' => route('categories.store'),
            'method' => 'POST',
            'submitLabel' => 'Create category',
        ])
    </div>
</x-layouts.app>
