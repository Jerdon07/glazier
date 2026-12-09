@props([
    'product',
])

@if ($product->image)
    <img
        src="{{ Storage::disk('public')->url($product->image) }}"
        alt="{{ $product->name }}"
        {{ $attributes->class('object-cover bg-base-200') }}
    />
@else
    <div {{ $attributes->class('grid place-items-center bg-base-200 text-base-content/30') }} aria-hidden="true">
        <x-lucide-donut class="size-1/3 max-h-12 max-w-12" />
    </div>
@endif
