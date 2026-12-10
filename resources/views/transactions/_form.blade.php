@php
    $symbol = $setting->currencySymbol();
    $isEditing = isset($transaction) && $transaction !== null;
@endphp

<form method="POST" action="{{ $isEditing ? route('transactions.update', $transaction) : route('transactions.store') }}" class="grid gap-6 xl:grid-cols-3">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="card p-6 xl:col-span-2">
        <h2 class="text-xl font-bold text-ink">Transaction details</h2>
        <p class="mt-1 text-[13px] text-ink-muted">Only the amount, category, and date are required.</p>

        <div class="mt-6 space-y-6">
            <fieldset>
                <legend class="label">Type</legend>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="income" class="peer sr-only" data-type-input @checked(old('type', $transaction?->type->value ?? 'expense') === 'income')>
                        <span class="flex items-center justify-center gap-2 rounded-xl border border-line bg-surface px-4 py-3 text-[15px] font-semibold text-ink-soft transition peer-checked:border-success peer-checked:bg-success-tint peer-checked:text-success peer-focus-visible:ring-2 peer-focus-visible:ring-success/30">
                            <x-icon name="trending-up" class="size-4" /> Income
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="expense" class="peer sr-only" data-type-input @checked(old('type', $transaction?->type->value ?? 'expense') === 'expense')>
                        <span class="flex items-center justify-center gap-2 rounded-xl border border-line bg-surface px-4 py-3 text-[15px] font-semibold text-ink-soft transition peer-checked:border-danger peer-checked:bg-danger-tint peer-checked:text-danger peer-focus-visible:ring-2 peer-focus-visible:ring-danger/30">
                            <x-icon name="transactions" class="size-4" /> Expense
                        </span>
                    </label>
                </div>
                @error('type')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </fieldset>

            <div>
                <label for="amount" class="label">Transaction Amount</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[15px] font-semibold text-ink-muted">{{ $symbol }}</span>
                    <input id="amount" name="amount" type="number" step="0.01" min="0.01" max="999999999.99" inputmode="decimal" value="{{ old('amount', $transaction?->amount) }}" required placeholder="0.00" class="field pl-10 @error('amount') field-error @enderror" data-amount-input>
                </div>
                @error('amount')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="label">Category</label>
                    <select id="category_id" name="category_id" class="field @error('category_id') field-error @enderror" data-category-select>
                        <option value="">Uncategorized</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" data-type="{{ $category->type->value }}" @selected((int) old('category_id', $transaction?->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="occurred_on" class="label">Date</label>
                    <input id="occurred_on" name="occurred_on" type="date" max="{{ now()->toDateString() }}" value="{{ old('occurred_on', $transaction?->occurred_on?->format('Y-m-d') ?? $defaultDate) }}" required class="field @error('occurred_on') field-error @enderror">
                    @error('occurred_on')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="description" class="label">Description</label>
                    <span class="text-[12px] font-medium text-ink-muted" data-description-counter>0 / 200</span>
                </div>
                <textarea id="description" name="description" rows="3" maxlength="200" placeholder="Optional — e.g. Campus lunch with friends" class="field resize-none @error('description') field-error @enderror" data-description-input>{{ old('description', $transaction?->description) }}</textarea>
                @error('description')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-start gap-3 rounded-xl bg-subtle px-4 py-3">
                <input type="checkbox" name="is_private" value="1" class="mt-0.5 size-4 rounded border-line text-brand focus:ring-brand" @checked(old('is_private', $transaction?->is_private))>
                <span class="text-[13px] text-ink-soft">
                    <span class="block font-semibold text-ink">Only visible to you</span>
                    Hide this description when exporting or sharing your data.
                </span>
            </label>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card p-6">
            <h2 class="text-sm font-semibold text-ink-soft">Balance after saving</h2>
            <p class="mt-3 text-[32px] font-bold leading-none tracking-tight text-success" data-balance-preview data-current-balance="{{ $currentBalance }}" data-currency-symbol="{{ $symbol }}">
                {{ $symbol }}{{ number_format($currentBalance, 2) }}
            </p>
            <p class="mt-2 text-[13px] text-ink-muted">
                Projected as of {{ $setting->formattedDate($previewDate) }} using the amount above.
            </p>

            <div class="mt-5 space-y-2 border-t border-line pt-4 text-[13px]">
                <div class="flex items-center justify-between">
                    <span class="text-ink-soft">Balance as of {{ $setting->formattedDate($previewDate) }}</span>
                    <span class="font-semibold text-ink">{{ $symbol }}{{ number_format($currentBalance, 2) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-ink-soft">Currency</span>
                    <span class="font-semibold text-ink">{{ $setting->default_currency }}</span>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <div class="flex flex-col gap-3">
                <button type="submit" class="btn-primary w-full">{{ $isEditing ? 'Save changes' : 'Save Transaction' }}</button>
                <a href="{{ route('transactions.index') }}" class="btn-ghost w-full">Cancel</a>
            </div>
            <p class="mt-4 text-center text-[12px] text-ink-muted">You can edit or delete this any time.</p>
        </div>
    </div>
</form>
