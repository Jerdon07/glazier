@props([
    'title',
    'icon' => 'donut',
])

<div {{ $attributes->class('flex flex-col items-center gap-3 rounded-box border border-dashed border-base-300 bg-base-100 px-6 py-12 text-center') }}>
    <x-dynamic-component :component="'lucide-' . $icon" class="size-8 text-base-content/40" />
    <p class="font-semibold">{{ $title }}</p>
    @if ($slot->isNotEmpty())
        <div class="max-w-sm text-sm text-base-content/70">{{ $slot }}</div>
    @endif
    @isset($actions)
        <div class="mt-2">{{ $actions }}</div>
    @endisset
</div>
