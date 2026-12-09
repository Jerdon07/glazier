<x-layout title="Edit recipe">
    <x-form-shell
        :action="route('products.recipes.update', [$product, $recipe])"
        method="PUT"
        title="Edit ingredient"
        description="Recipe for {{ $product->name }}"
        submit="Update Recipe"
        :cancel="route('products.show', $product)"
    >
        @include('pages.products.recipes._form', ['recipe' => $recipe])
    </x-form-shell>
</x-layout>
