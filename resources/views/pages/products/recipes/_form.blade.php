@php
    $recipe ??= null;
    $units = $ingredients->mapWithKeys(fn ($ingredient) => [$ingredient->id => $ingredient->unit->value]);
@endphp

<input type="hidden" name="product_id" value="{{ $product->id }}">

<div class="md:col-span-2" x-data="{ selected: @js((string) old('ingredient_id', $recipe?->ingredient_id ?? '')), units: @js($units) }">
    <div class="grid gap-4 md:grid-cols-2">
        <x-field name="ingredient_id" label="Ingredient" required for="recipe">
            <select name="ingredient_id" id="recipe" x-model="selected" class="select w-full @error('ingredient_id') select-error @enderror">
                <option value="" disabled @selected(! old('ingredient_id', $recipe?->ingredient_id))>Select an ingredient</option>
                @foreach ($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}" @selected(old('ingredient_id', $recipe?->ingredient_id) == $ingredient->id)>
                        {{ $ingredient->name }}
                    </option>
                @endforeach
            </select>
        </x-field>

        <x-field name="quantity_required" label="Quantity per piece" required for="quantity">
            <label class="input w-full @error('quantity_required') input-error @enderror">
                <input type="number" step="any" min="0" name="quantity_required" id="quantity" value="{{ old('quantity_required', $recipe?->quantity_required) }}" placeholder="0" class="tabular-nums">
                <span class="text-base-content/60" x-text="units[selected] ?? 'unit'"></span>
            </label>
        </x-field>
    </div>
</div>
