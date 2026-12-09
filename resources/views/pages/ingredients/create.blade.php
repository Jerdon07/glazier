<x-layout title="Add ingredient">
    <x-form-shell
        :action="route('ingredients.store')"
        title="Add a new ingredient"
        submit="Create Ingredient"
        :cancel="route('ingredients.index')"
    >
        @include('pages.ingredients._form')
    </x-form-shell>
</x-layout>
