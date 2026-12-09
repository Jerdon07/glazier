<x-layout title="Dashboard">
    <div class="space-y-6">
        <x-page-header eyebrow="{{ now()->format('l, F j') }}" title="Dashboard" description="What needs your attention before the next batch.">
            <x-slot:actions>
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <x-lucide-plus class="size-5" />
                    Add Product
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="grid divide-y divide-base-300 rounded-box border border-base-300 bg-base-100 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <x-stat label="Products" :value="$products_count" icon="donut" :href="route('products.index')" />
            <x-stat label="Ingredients" :value="$ingredients_count" icon="wheat" :href="route('ingredients.index')" />
            <x-stat label="Users" :value="$users_count" icon="users" />
        </div>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
            <section class="rounded-box border border-base-300 bg-base-100">
                <div class="flex items-center justify-between border-b border-base-300 px-5 py-3">
                    <h2 class="font-semibold">Latest products</h2>
                    <a href="{{ route('products.index') }}" class="btn btn-ghost btn-xs">View all</a>
                </div>
                @if ($latest_products->isEmpty())
                    <p class="px-5 py-8 text-center text-sm text-base-content/60">No products yet.</p>
                @else
                    <ul class="divide-y divide-base-300">
                        @foreach ($latest_products as $product)
                            <li>
                                <a href="{{ route('products.show', $product) }}" class="flex items-center gap-3 px-5 py-3 hover:bg-base-200/60">
                                    <x-product-thumb :product="$product" class="size-10 shrink-0 rounded-field" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-medium">{{ $product->name }}</p>
                                        <p class="text-xs text-base-content/60">Added {{ $product->created_at?->diffForHumans() }}</p>
                                    </div>
                                    <x-availability-badge :available="$product->is_available" class="hidden sm:inline-flex" />
                                    <x-price :amount="$product->price" class="w-20 text-right font-medium" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="self-start rounded-box border border-base-300 bg-base-100">
                <div class="flex items-center gap-2 border-b border-base-300 px-5 py-3">
                    <x-lucide-triangle-alert class="size-4 text-warning" />
                    <h2 class="font-semibold">Needs attention</h2>
                </div>
                @if ($products_without_recipe->isEmpty() && $unavailable_products->isEmpty())
                    <p class="flex items-center gap-2 px-5 py-8 text-sm text-base-content/60">
                        <x-lucide-circle-check class="size-4 text-success" />
                        Every product has a recipe and is on the menu.
                    </p>
                @else
                    <ul class="divide-y divide-base-300 text-sm">
                        @foreach ($products_without_recipe as $product)
                            <li class="flex items-center justify-between gap-3 px-5 py-3">
                                <div class="min-w-0">
                                    <p class="truncate font-medium">{{ $product->name }}</p>
                                    <p class="text-xs text-base-content/60">No recipe, so cost is unknown</p>
                                </div>
                                <a href="{{ route('products.recipes.create', $product) }}" class="btn btn-sm shrink-0">
                                    <x-lucide-plus class="size-4" />
                                    Recipe
                                </a>
                            </li>
                        @endforeach
                        @foreach ($unavailable_products as $product)
                            <li class="flex items-center justify-between gap-3 px-5 py-3">
                                <div class="min-w-0">
                                    <p class="truncate font-medium">{{ $product->name }}</p>
                                    <p class="text-xs text-base-content/60">Marked sold out</p>
                                </div>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm shrink-0">
                                    <x-lucide-pencil class="size-4" />
                                    Edit
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
</x-layout>
