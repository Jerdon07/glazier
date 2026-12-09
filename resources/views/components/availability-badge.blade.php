@props([
    'available' => false,
])

<span {{ $attributes->class([
    'badge badge-sm gap-1.5 whitespace-nowrap',
    'badge-success badge-soft' => $available,
    'badge-ghost text-base-content/60' => ! $available,
]) }}>
    <span @class(['size-1.5 rounded-full', 'bg-success' => $available, 'bg-base-content/40' => ! $available])></span>
    {{ $available ? 'Available' : 'Sold out' }}
</span>
