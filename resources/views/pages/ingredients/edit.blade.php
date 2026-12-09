<x-layout title="Edit {{ $ingredient->name }}">
    <x-form-shell
        :action="route('ingredients.update', $ingredient)"
        method="PUT"
        title="Edit {{ $ingredient->name }}"
        submit="Update Ingredient"
        :cancel="route('ingredients.index')"
    >
        @include('pages.ingredients._form', ['ingredient' => $ingredient])
    </x-form-shell>
</x-layout>
