@props([
    'amount',
])

<span {{ $attributes->class('tabular-nums') }}>₱{{ number_format((float) $amount, 2) }}</span>
