@php($ingredient ??= null)

<x-field name="name" label="Ingredient name" required wide>
    <input type="text" name="name" id="name" value="{{ old('name', $ingredient?->name) }}" placeholder="e.g. Bread flour"
        class="input w-full @error('name') input-error @enderror">
</x-field>

<x-field name="unit" label="Unit of measurement" required>
    <select name="unit" id="unit" class="select w-full @error('unit') select-error @enderror">
        <option value="" disabled @selected(! old('unit', $ingredient?->unit?->value))>Select a unit</option>
        @foreach ($units as $unit)
            <option value="{{ $unit->value }}" @selected(old('unit', $ingredient?->unit?->value) === $unit->value)>
                {{ $unit->name }} ({{ $unit->value }})
            </option>
        @endforeach
    </select>
</x-field>

<x-field name="cost_per_unit" label="Cost per unit" required hint="What you pay for one unit, in pesos.">
    <label class="input w-full @error('cost_per_unit') input-error @enderror">
        <span class="text-base-content/60">₱</span>
        <input type="number" step="0.01" min="0" name="cost_per_unit" id="cost_per_unit" value="{{ old('cost_per_unit', $ingredient?->cost_per_unit) }}" placeholder="0.00" class="tabular-nums">
    </label>
</x-field>
