@props([
    'product',
    'delete_button' => false,
    'show_button' => false,
    'edit_button' => false,
    'add_recipe_button' => false,
])

{{-- Menu-board card: image and price lead, owner tools sit quietly in the footer. --}}
<article @class([
    'group flex flex-col overflow-hidden rounded-box border border-base-300 bg-base-100',
    'opacity-70' => ! $product->is_available,
])>
    <a href="{{ route('products.show', $product) }}" class="relative block" tabindex="-1" aria-hidden="true">
        <x-product-thumb :product="$product" class="aspect-[4/3] w-full" />
        <x-availability-badge :available="$product->is_available" class="absolute left-3 top-3 bg-base-100" />
    </a>

    <div class="flex flex-1 flex-col gap-1 p-4">
        <div class="flex items-baseline justify-between gap-3">
            <h2 class="truncate font-semibold">
                <a href="{{ route('products.show', $product) }}" class="hover:underline">{{ $product->name }}</a>
            </h2>
            <x-price :amount="$product->price" class="shrink-0 font-semibold text-primary" />
        </div>

        @if ($product->description)
            <p class="line-clamp-2 text-sm text-base-content/70">{{ $product->description }}</p>
        @endif

        @if ($show_button || $edit_button || $delete_button || $add_recipe_button)
            <div class="mt-auto flex items-center justify-end gap-1 pt-3">
                @if ($show_button)
                    <a href="{{ route('products.show', $product) }}" data-test="show-button" class="btn btn-ghost btn-sm btn-square" aria-label="View {{ $product->name }}">
                        <x-lucide-eye class="size-4" />
                    </a>
                @endif

                @can('is-owner')
                    @if ($add_recipe_button)
                        <a href="{{ route('products.recipes.create', $product) }}" data-test="create-button" class="btn btn-ghost btn-sm btn-square" aria-label="Add ingredient to recipe">
                            <x-lucide-plus class="size-4" />
                        </a>
                    @endif
                    @if ($edit_button)
                        <a href="{{ route('products.edit', $product) }}" data-test="edit-button" class="btn btn-ghost btn-sm btn-square" aria-label="Edit {{ $product->name }}">
                            <x-lucide-pencil class="size-4" />
                        </a>
                    @endif
                    @if ($delete_button)
                        <button type="submit" form="{{ $product->id }}-delete-form" data-test="delete-button" class="btn btn-ghost btn-sm btn-square text-error" aria-label="Delete {{ $product->name }}">
                            <x-lucide-trash-2 class="size-4" />
                        </button>
                    @endif
                @endcan
            </div>
        @endif
    </div>

    @can('is-owner')
        @if ($delete_button)
            <form action="{{ route('products.destroy', $product) }}" method="post" id="{{ $product->id }}-delete-form" class="hidden" onsubmit="return confirm('Delete this product?')">
                @csrf
                @method('DELETE')
            </form>
        @endif
    @endcan
</article>
