@props(['label', 'icon' => 'wallet', 'tone' => 'brand'])

@php
    $tones = [
        'brand' => 'bg-brand-tint text-brand',
        'success' => 'bg-success-tint text-success',
        'danger' => 'bg-danger-tint text-danger',
        'navy' => 'bg-navy/5 text-navy',
    ];
@endphp

<div class="card p-6">
    <div class="flex items-start justify-between gap-4">
        <p class="text-sm font-semibold text-ink-soft">{{ $label }}</p>
        <span class="grid size-9 place-items-center rounded-xl {{ $tones[$tone] ?? $tones['brand'] }}">
            <x-icon :name="$icon" class="size-5" />
        </span>
    </div>

    <p class="mt-4 text-[32px] font-bold leading-none tracking-tight text-ink">{{ $slot }}</p>

    @isset($meta)
        <p class="mt-2 text-[13px] text-ink-muted">{{ $meta }}</p>
    @endisset
</div>
