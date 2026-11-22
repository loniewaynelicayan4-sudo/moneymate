@php
    $symbol = $setting->currencySymbol();
@endphp

<form method="POST" action="{{ $action }}" class="card space-y-6 p-6">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="type" class="label">Type</label>
            <select id="type" name="type" class="field @error('type') field-error @enderror" required>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(old('type', $recurring->type?->value) === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </select>
            @error('type')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="amount" class="label">Amount</label>
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[15px] font-semibold text-ink-muted">{{ $symbol }}</span>
                <input id="amount" name="amount" type="number" step="0.01" min="0.01" value="{{ old('amount', $recurring->amount) }}" required class="field pl-10 @error('amount') field-error @enderror">
            </div>
            @error('amount')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="frequency" class="label">Frequency</label>
            <select id="frequency" name="frequency" class="field @error('frequency') field-error @enderror" required>
                @foreach ($frequencies as $frequency)
                    <option value="{{ $frequency->value }}" @selected(old('frequency', $recurring->frequency?->value) === $frequency->value)>{{ $frequency->label() }}</option>
                @endforeach
            </select>
            @error('frequency')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="next_run_on" class="label">Next run date</label>
            <input id="next_run_on" name="next_run_on" type="date" value="{{ old('next_run_on', $recurring->next_run_on?->toDateString()) }}" required class="field @error('next_run_on') field-error @enderror">
            @error('next_run_on')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="end_on" class="label">End date (optional)</label>
            <input id="end_on" name="end_on" type="date" value="{{ old('end_on', $recurring->end_on?->toDateString()) }}" class="field @error('end_on') field-error @enderror">
            @error('end_on')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category_id" class="label">Category (optional)</label>
            <select id="category_id" name="category_id" class="field @error('category_id') field-error @enderror">
                <option value="">Uncategorized</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $recurring->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="label">Description</label>
        <input id="description" name="description" type="text" maxlength="200" value="{{ old('description', $recurring->description) }}" class="field @error('description') field-error @enderror" placeholder="e.g. Monthly rent">
        @error('description')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-3 text-[14px] text-ink-soft">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $recurring->is_active)) class="size-4 rounded border-line text-brand">
        Active rule
    </label>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('recurring.index') }}" class="btn-ghost">Cancel</a>
    </div>
</form>
