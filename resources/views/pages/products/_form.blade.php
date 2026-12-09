@php($product ??= null)

<x-field name="name" label="Product name" required>
    <input type="text" name="name" id="name" value="{{ old('name', $product?->name) }}" placeholder="e.g. Strawberry Glazed"
        class="input w-full @error('name') input-error @enderror">
</x-field>

<x-field name="price" label="Price" required>
    <label class="input w-full @error('price') input-error @enderror">
        <span class="text-base-content/60">₱</span>
        <input type="number" name="price" id="price" step="0.01" min="0" value="{{ old('price', $product?->price) }}" placeholder="0.00" class="tabular-nums">
    </label>
</x-field>

<x-field name="description" label="Description" wide>
    <textarea name="description" id="description" rows="3" placeholder="What makes this one special?"
        class="textarea w-full @error('description') textarea-error @enderror">{{ old('description', $product?->description) }}</textarea>
</x-field>

<div
    class="flex flex-col gap-1 md:col-span-2"
    x-data="{ preview: @js($product?->image ? Storage::disk('public')->url($product->image) : null) }"
>
    <label for="image" class="text-sm font-medium">Photo</label>
    <div class="flex items-center gap-4">
        <div class="grid size-20 shrink-0 place-items-center overflow-hidden rounded-field border border-base-300 bg-base-200">
            <img x-show="preview" x-cloak :src="preview" alt="Selected product photo" class="size-full object-cover">
            <x-lucide-image-plus x-show="!preview" class="size-6 text-base-content/40" />
        </div>
        <input type="file" name="image" id="image" accept="image/*"
            x-on:change="const f = $event.target.files[0]; preview = f ? URL.createObjectURL(f) : preview"
            class="file-input w-full @error('image') file-input-error @enderror">
    </div>
    <x-error name="image" />
</div>

<label for="is_available" class="flex cursor-pointer items-center justify-between gap-4 rounded-field border border-base-300 px-4 py-3 md:col-span-2">
    <span>
        <span class="block text-sm font-medium">Available today</span>
        <span class="block text-xs text-base-content/60">Customers see sold-out items greyed out on the menu.</span>
    </span>
    <input type="checkbox" name="is_available" id="is_available" class="toggle toggle-success"
        @checked($product ? $product->is_available : true)>
</label>
