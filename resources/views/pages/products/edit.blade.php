<x-layout title="Edit {{ $product->name }}">
    <x-form-shell
        :action="route('products.update', $product)"
        method="PUT"
        title="Edit {{ $product->name }}"
        submit="Update Product"
        :cancel="route('products.show', $product)"
        multipart
    >
        @include('pages.products._form', ['product' => $product])
    </x-form-shell>
</x-layout>
