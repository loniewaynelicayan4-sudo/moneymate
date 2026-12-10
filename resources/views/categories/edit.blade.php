<x-layouts.app breadcrumb="Edit category" title="Edit category · MoneyMate">
    <div class="mx-auto max-w-[760px] space-y-6">
        <div>
            <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:underline">
                <x-icon name="arrow-left" class="size-4" /> Back to categories
            </a>
            <h1 class="mt-2 text-[32px] font-bold tracking-tight text-ink">Edit category</h1>
            <p class="mt-1 text-[15px] text-ink-soft">Existing transactions keep this category.</p>
        </div>

        @include('categories._form', [
            'action' => route('categories.update', $category),
            'method' => 'PUT',
            'submitLabel' => 'Save changes',
        ])
    </div>
</x-layouts.app>
