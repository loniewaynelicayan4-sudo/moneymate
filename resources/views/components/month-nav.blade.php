@props(['month', 'route'])

@php
    $isCurrentMonth = $month->isSameMonth(now());
@endphp

<div class="flex items-center gap-2">
    <a href="{{ route($route, ['month' => $month->copy()->subMonth()->format('Y-m')]) }}" class="grid size-9 place-items-center rounded-xl border border-line bg-surface text-ink-soft transition hover:bg-subtle" aria-label="Previous month">
        <x-icon name="chevron-left" class="size-4" />
    </a>

    <span class="min-w-[136px] text-center text-sm font-semibold text-ink">{{ $month->format('F Y') }}</span>

    <a href="{{ route($route, ['month' => $month->copy()->addMonth()->format('Y-m')]) }}" class="grid size-9 place-items-center rounded-xl border border-line bg-surface text-ink-soft transition hover:bg-subtle" aria-label="Next month">
        <x-icon name="chevron-right" class="size-4" />
    </a>

    @unless ($isCurrentMonth)
        <a href="{{ route($route) }}" class="ml-1 text-[13px] font-semibold text-brand hover:underline">This month</a>
    @endunless
</div>
