<x-layout title="Products">
    <div class="space-y-6">
        @can('is-owner')
            <x-page-header title="Products" description="Your catalog: prices, availability and recipes at a glance.">
                <x-slot:actions>
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        <x-lucide-plus class="size-5" />
                        Add Product
                    </a>
                </x-slot:actions>
            </x-page-header>
        @else
            <x-page-header eyebrow="Today's menu" title="Our doughnuts" description="Fresh from the fryer. Sold-out items come back with the next batch." />
        @endcan

        @if ($products->isEmpty())
            <x-empty-state title="Products is Empty" icon="donut">
                You don't have a product yet.
                @can('is-owner')
                    <x-slot:actions>
                        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">Add your first product</a>
                    </x-slot:actions>
                @endcan
            </x-empty-state>
        @else
            @can('is-owner')
                {{-- Owner: dense list for scanning and quick edits --}}
                <div class="overflow-x-auto rounded-box border border-base-300 bg-base-100">
                    <table class="table">
                        <thead>
                            <tr class="text-xs uppercase tracking-wider text-base-content/60">
                                <th>Product</th>
                                <th class="text-right">Price</th>
                                <th>Status</th>
                                <th class="text-right"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr class="hover:bg-base-200/60">
                                    <td>
                                        <a href="{{ route('products.show', $product) }}" class="flex items-center gap-3">
                                            <x-product-thumb :product="$product" class="size-11 shrink-0 rounded-field" />
                                            <div class="min-w-0">
                                                <p class="truncate font-medium hover:underline">{{ $product->name }}</p>
                                                <p class="max-w-xs truncate text-xs text-base-content/60">{{ $product->description }}</p>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="text-right font-medium"><x-price :amount="$product->price" /></td>
                                    <td><x-availability-badge :available="$product->is_available" /></td>
                                    <td>
                                        <div class="flex justify-end gap-1">
                                            <a href="{{ route('products.show', $product) }}" data-test="show-button" class="btn btn-ghost btn-sm btn-square" aria-label="View {{ $product->name }}">
                                                <x-lucide-eye class="size-4" />
                                            </a>
                                            <a href="{{ route('products.edit', $product) }}" data-test="edit-button" class="btn btn-ghost btn-sm btn-square" aria-label="Edit {{ $product->name }}">
                                                <x-lucide-pencil class="size-4" />
                                            </a>
                                            <button type="submit" form="{{ $product->id }}-delete-form" data-test="delete-button" class="btn btn-ghost btn-sm btn-square text-error" aria-label="Delete {{ $product->name }}">
                                                <x-lucide-trash-2 class="size-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @foreach ($products as $product)
                    <form action="{{ route('products.destroy', $product) }}" method="post" id="{{ $product->id }}-delete-form" class="hidden" onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            @else
                {{-- Customer: menu board --}}
                <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
                    @foreach ($products as $product)
                        <x-card.product-card :product="$product" />
                    @endforeach
                </div>
            @endcan

            <x-pagination :paginator="$products" />
        @endif
    </div>
</x-layout>
