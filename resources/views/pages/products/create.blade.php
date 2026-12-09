<x-layout title="Add product">
    <x-form-shell
        :action="route('products.store')"
        title="Add a new product"
        description="New products notify your customers right away."
        submit="Create Product"
        :cancel="route('products.index')"
        multipart
    >
        @include('pages.products._form')
    </x-form-shell>
</x-layout>
