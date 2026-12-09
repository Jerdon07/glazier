@php
    $lines = $product->recipes->map(fn ($recipe) => [
        'recipe' => $recipe,
        'cost' => (float) $recipe->quantity_required * (float) $recipe->ingredient->cost_per_unit,
    ]);
    $ingredientCost = $lines->sum('cost');
    $price = (float) $product->price;
    $margin = $price - $ingredientCost;
    $marginRate = $price > 0 ? ($margin / $price) * 100 : null;
@endphp

<x-layout :title="$product->name">
    <div class="space-y-6">
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-sm text-base-content/70 hover:text-base-content">
            <x-lucide-arrow-left class="size-4" />
            All products
        </a>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
            {{-- Product --}}
            <section class="overflow-hidden rounded-box border border-base-300 bg-base-100 self-start">
                <x-product-thumb :product="$product" class="aspect-[4/3] w-full" />

                <div class="space-y-4 p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0 space-y-2">
                            <h1 class="text-2xl font-bold tracking-tight">{{ $product->name }}</h1>
                            <x-availability-badge :available="$product->is_available" />
                        </div>
                        <x-price :amount="$product->price" class="text-2xl font-bold text-primary" />
                    </div>

                    @if ($product->description)
                        <p class="text-sm leading-relaxed text-base-content/80">{{ $product->description }}</p>
                    @endif

                    @can('is-owner')
                        <div class="flex gap-2 border-t border-base-300 pt-4">
                            <a href="{{ route('products.edit', $product) }}" data-test="edit-button" class="btn btn-sm">
                                <x-lucide-pencil class="size-4" />
                                Edit
                            </a>
                            <button type="submit" form="{{ $product->id }}-delete-form" data-test="delete-button" class="btn btn-sm btn-ghost text-error">
                                <x-lucide-trash-2 class="size-4" />
                                Delete
                            </button>
                        </div>
                    @endcan
                </div>
            </section>

            {{-- Recipe spec sheet --}}
            <section class="self-start rounded-box border border-base-300 bg-base-100">
                <div class="flex items-center justify-between gap-4 border-b border-base-300 px-6 py-4">
                    <div>
                        <h2 class="font-semibold">Recipe</h2>
                        <p class="text-xs text-base-content/60">Ingredients per piece</p>
                    </div>
                    @can('is-owner')
                        <a href="{{ route('products.recipes.create', $product) }}" data-test="create-button" class="btn btn-primary btn-sm">
                            <x-lucide-plus class="size-4" />
                            Add ingredient
                        </a>
                    @endcan
                </div>

                @if ($lines->isEmpty())
                    <div class="px-6 py-10 text-center text-sm text-base-content/60">
                        <x-lucide-clipboard-list class="mx-auto mb-2 size-6 text-base-content/40" />
                        No ingredients listed for this product yet.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr class="text-xs uppercase tracking-wider text-base-content/60">
                                    <th>Ingredient</th>
                                    <th class="text-right">Quantity</th>
                                    @can('is-owner')
                                        <th class="text-right">Cost</th>
                                        <th><span class="sr-only">Actions</span></th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lines as ['recipe' => $recipe, 'cost' => $cost])
                                    <tr>
                                        <td class="font-medium">{{ $recipe->ingredient->name }}</td>
                                        <td class="text-right tabular-nums">
                                            {{ rtrim(rtrim(number_format((float) $recipe->quantity_required, 2), '0'), '.') }}
                                            <span class="text-base-content/60">{{ $recipe->ingredient->unit }}</span>
                                        </td>
                                        @can('is-owner')
                                            <td class="text-right"><x-price :amount="$cost" /></td>
                                            <td>
                                                <div class="flex justify-end gap-1">
                                                    <a href="{{ route('products.recipes.edit', [$product, $recipe]) }}" class="btn btn-ghost btn-xs btn-square" aria-label="Edit {{ $recipe->ingredient->name }}">
                                                        <x-lucide-pencil class="size-4" />
                                                    </a>
                                                    <button type="submit" form="{{ $recipe->id }}-recipe-delete-form" class="btn btn-ghost btn-xs btn-square text-error" aria-label="Remove {{ $recipe->ingredient->name }}">
                                                        <x-lucide-trash-2 class="size-4" />
                                                    </button>
                                                </div>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            </tbody>
                            @can('is-owner')
                                <tfoot class="text-sm text-base-content">
                                    <tr class="border-t border-base-300">
                                        <td colspan="2">Ingredient cost</td>
                                        <td class="text-right font-semibold"><x-price :amount="$ingredientCost" /></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            Gross margin
                                            @if ($marginRate !== null)
                                                <span class="text-base-content/60 tabular-nums">({{ number_format($marginRate, 0) }}%)</span>
                                            @endif
                                        </td>
                                        <td @class(['text-right font-semibold', 'text-success' => $margin >= 0, 'text-error' => $margin < 0])>
                                            <x-price :amount="$margin" />
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            @endcan
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>

    @can('is-owner')
        <form action="{{ route('products.destroy', $product) }}" method="post" id="{{ $product->id }}-delete-form" class="hidden" onsubmit="return confirm('Delete this product?')">
            @csrf
            @method('DELETE')
        </form>
        @foreach ($product->recipes as $recipe)
            <form action="{{ route('products.recipes.destroy', [$product, $recipe]) }}" method="post" id="{{ $recipe->id }}-recipe-delete-form" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endcan
</x-layout>
