<form method="POST" action="{{ $action }}" class="card space-y-6 p-6">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div>
        <label for="name" class="label">Name</label>
        <input id="name" name="name" type="text" maxlength="60" value="{{ old('name', $category->name) }}" required class="field @error('name') field-error @enderror" placeholder="e.g. Rent">
        @error('name')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="type" class="label">Type</label>
            <select id="type" name="type" class="field @error('type') field-error @enderror">
                <option value="expense" @selected(old('type', $category->type->value) === 'expense')>Expense</option>
                <option value="income" @selected(old('type', $category->type->value) === 'income')>Income</option>
            </select>
            @error('type')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="sort_order" class="label">Sort order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="65535" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="field @error('sort_order') field-error @enderror">
            <p class="hint">Lower numbers appear first in the category list.</p>
            @error('sort_order')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="color" class="label">Color</label>
            <div class="flex items-center gap-3">
                <input id="color" name="color" type="color" value="{{ old('color', $category->color ?: '#4778F5') }}" class="h-11 w-16 cursor-pointer rounded-lg border border-line bg-surface p-1">
                <span class="text-[13px] text-ink-muted">Used in charts and badges.</span>
            </div>
            @error('color')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="icon" class="label">Icon label <span class="font-normal text-ink-muted">(optional)</span></label>
            <input id="icon" name="icon" type="text" maxlength="40" value="{{ old('icon', $category->icon) }}" class="field @error('icon') field-error @enderror" placeholder="e.g. home">
            @error('icon')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('categories.index') }}" class="btn-ghost">Cancel</a>
    </div>
</form>
