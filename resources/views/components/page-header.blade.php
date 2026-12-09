@props([
    'title',
    'description' => null,
    'eyebrow' => null,
])

<header {{ $attributes->class('flex flex-col gap-4 border-b border-base-300 pb-6 sm:flex-row sm:items-end sm:justify-between') }}>
    <div class="min-w-0 space-y-1">
        @if ($eyebrow)
            <p class="text-xs font-semibold uppercase tracking-wider text-base-content/60">{{ $eyebrow }}</p>
        @endif
        <h1 class="text-2xl font-bold tracking-tight">{{ $title }}</h1>
        @if ($description)
            <p class="text-sm text-base-content/70">{{ $description }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</header>
