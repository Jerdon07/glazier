<x-layout title="Ingredients">
    <div class="space-y-6">
        <x-page-header title="Ingredients" description="Unit costs feed every product's recipe costing.">
            <x-slot:actions>
                <a href="{{ route('ingredients.create') }}" class="btn btn-primary">
                    <x-lucide-plus class="size-5" />
                    Add Ingredient
                </a>
            </x-slot:actions>
        </x-page-header>

        @if ($ingredients->isEmpty())
            <x-empty-state title="No ingredients yet" icon="wheat">
                Add your first ingredient to start costing recipes.
            </x-empty-state>
        @else
            <div class="overflow-x-auto rounded-box border border-base-300 bg-base-100">
                <table class="table">
                    <thead>
                        <tr class="text-xs uppercase tracking-wider text-base-content/60">
                            <th>Ingredient</th>
                            <th>Unit</th>
                            <th class="text-right">Cost per unit</th>
                            <th><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ingredients as $ingredient)
                            <tr class="hover:bg-base-200/60">
                                <td class="font-medium">{{ $ingredient->name }}</td>
                                <td><span class="badge badge-ghost badge-sm font-mono">{{ $ingredient->unit }}</span></td>
                                <td class="text-right"><x-price :amount="$ingredient->cost_per_unit" /></td>
                                <td>
                                    <div class="flex justify-end gap-1">
                                        <a href="{{ route('ingredients.edit', $ingredient) }}" class="btn btn-ghost btn-sm btn-square" aria-label="Edit {{ $ingredient->name }}">
                                            <x-lucide-pencil class="size-4" />
                                        </a>
                                        <button type="submit" form="{{ $ingredient->id }}-delete-form" class="btn btn-ghost btn-sm btn-square text-error" aria-label="Delete {{ $ingredient->name }}">
                                            <x-lucide-trash-2 class="size-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @foreach ($ingredients as $ingredient)
                <form action="{{ route('ingredients.destroy', $ingredient) }}" method="post" id="{{ $ingredient->id }}-delete-form" class="hidden" onsubmit="return confirm('Delete {{ addslashes($ingredient->name) }}?')">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach

            <x-pagination :paginator="$ingredients" />
        @endif
    </div>
</x-layout>
