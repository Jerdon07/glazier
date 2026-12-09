@props([
    'label',
    'value',
    'icon',
    'href' => null,
])

<div class="flex items-center gap-3 px-5 py-4">
    <span class="grid size-9 shrink-0 place-items-center rounded-field bg-base-200 text-base-content/70">
        <x-dynamic-component :component="'lucide-' . $icon" class="size-5" />
    </span>
    <div class="min-w-0">
        <p class="text-xs font-medium uppercase tracking-wider text-base-content/60">{{ $label }}</p>
        <p class="text-2xl font-bold tabular-nums leading-tight">{{ $value }}</p>
    </div>
    @if ($href)
        <a href="{{ $href }}" class="btn btn-ghost btn-sm btn-square ml-auto" aria-label="Open {{ $label }}">
            <x-lucide-arrow-right class="size-4" />
        </a>
    @endif
</div>
