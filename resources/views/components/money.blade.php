@props(['amount' => 0, 'symbol' => '₱', 'signed' => false, 'decimals' => true])

@php
    $value = (float) $amount;
    $absolute = abs($value);
    $formatted = $symbol . number_format($absolute, $decimals ? 2 : 0);
    $prefix = '';

    if ($signed) {
        $prefix = $value < 0 ? '−' : '+';
    }
@endphp

<span {{ $attributes }}>{{ $prefix }}{{ $formatted }}</span>
