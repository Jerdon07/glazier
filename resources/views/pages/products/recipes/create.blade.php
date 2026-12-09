<x-layout title="Add ingredient to {{ $product->name }}">
    <x-form-shell
        :action="route('products.recipes.store', $product)"
        title="Add ingredient"
        description="Recipe for {{ $product->name }}"
        submit="Add Recipe"
        :cancel="route('products.show', $product)"
    >
        @include('pages.products.recipes._form')
    </x-form-shell>
</x-layout>
