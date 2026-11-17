<x-layout>

    <div class="m-4 space-y-6">
        <div class="w-full flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            {{-- Heading --}}
            <x-heading
                title="My Products"
                description="The List of all your created products"
            />

            {{-- Create Button --}}
            @can('is-owner')
                <a  href="/products/create" class="self-end md:self-auto btn btn-secondary">
                    Add Product
                </a>
            @endcan
        </div>

        {{-- Products --}}
        @if ($products->isNotEmpty())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2 md:gap-4">
                @foreach ($products as $product)
                    {{-- Card --}}
                    <x-card.product-card 
                        :product="$product"
                        show_button 
                        edit_button 
                        delete_button
                    />
                @endforeach
            </div>
        @else
        <div class="card bg-base-100 w-full shadow-sm">
            <div class="card-body mx-auto">
                <h2 class="card-title mx-auto">
                    Products is Empty
                </h2>
                <x-lucide-ghost class="size-8 mx-auto" />
                You don't have a product yet...
            </div>
        </div>
        @endif

        <div class="w-full flex items-center justify-end space-x-2">
            
            <form action="/products" method="get">
                <input type="hidden" name="page" value="{{ $products->currentPage() - 1 }}">
                <button 
                    type="submit" 
                    @class([
                        'btn', 
                        'btn-disabled' => $products->currentPage() <= 1])
                >
                    Prev
                </button>
            </form>

            <p>{{ $products->currentPage() }}-{{ $products->lastPage() }}</p>
    
            <form action="/products" method="get">
                <input type="hidden" name="page" value="{{ $products->currentPage() + 1 }}">
                <button 
                    type="submit" 
                    @class([
                        'btn', 
                        'btn-disabled' => $products->currentPage() >= $products->lastPage()])
                >
                    Next
                </button>
            </form>
        </div>
    </div>
</x-layout>