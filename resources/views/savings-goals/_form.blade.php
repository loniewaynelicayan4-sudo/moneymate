@php $symbol = $setting->currencySymbol(); @endphp

<form method="POST" action="{{ $action }}" class="card space-y-6 p-6">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div>
        <label for="name" class="label">Goal name</label>
        <input id="name" name="name" type="text" maxlength="120" value="{{ old('name', $goal->name) }}" required class="field @error('name') field-error @enderror" placeholder="e.g. Emergency fund">
        @error('name')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="target_amount" class="label">Target amount</label>
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[15px] font-semibold text-ink-muted">{{ $symbol }}</span>
                <input id="target_amount" name="target_amount" type="number" step="0.01" min="0.01" value="{{ old('target_amount', $goal->target_amount) }}" required class="field pl-10 @error('target_amount') field-error @enderror">
            </div>
            @error('target_amount')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="target_date" class="label">Target date (optional)</label>
            <input id="target_date" name="target_date" type="date" value="{{ old('target_date', $goal->target_date?->toDateString()) }}" class="field @error('target_date') field-error @enderror">
            @error('target_date')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="label">Notes (optional)</label>
        <textarea id="description" name="description" rows="3" maxlength="500" class="field @error('description') field-error @enderror">{{ old('description', $goal->description) }}</textarea>
        @error('description')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('savings-goals.index') }}" class="btn-ghost">Cancel</a>
    </div>
</form>
