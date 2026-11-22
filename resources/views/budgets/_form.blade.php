@php
    $symbol = $setting->currencySymbol();
    $selectedMonth = old('month', $budget->month?->format('Y-m') ?? $month?->format('Y-m') ?? now()->format('Y-m'));
@endphp

<form method="POST" action="{{ $action }}" class="card space-y-6 p-6">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="month" class="label">Month</label>
            <input id="month" name="month" type="month" value="{{ $selectedMonth }}" required class="field @error('month') field-error @enderror">
            @error('month')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="amount" class="label">Monthly limit</label>
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[15px] font-semibold text-ink-muted">{{ $symbol }}</span>
                <input id="amount" name="amount" type="number" step="0.01" min="0.01" max="999999999.99" value="{{ old('amount', $budget->amount) }}" required class="field pl-10 @error('amount') field-error @enderror" placeholder="0.00">
            </div>
            @error('amount')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="category_id" class="label">Category</label>
        <select id="category_id" name="category_id" required class="field @error('category_id') field-error @enderror">
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $budget->category_id) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')
            <p class="error-text">{{ $message }}</p>
        @enderror
        <p class="hint">Only expense categories can have a monthly limit.</p>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('budgets.index', ['month' => $selectedMonth]) }}" class="btn-ghost">Cancel</a>
    </div>
</form>
