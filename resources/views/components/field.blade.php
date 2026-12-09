@props([
    'name',
    'label',
    'required' => false,
    'wide' => false,
    'hint' => null,
])

<div @class(['flex flex-col gap-1', 'md:col-span-2' => $wide])>
    <label for="{{ $attributes->get('for', $name) }}" class="text-sm font-medium">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>

    {{ $slot }}

    @if ($hint)
        <p class="text-xs text-base-content/60">{{ $hint }}</p>
    @endif
    <x-error :name="$name" />
</div>
