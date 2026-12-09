@props([
    'name',
])

@error($name)
    <p class="text-xs text-error">{{ $message }}</p>
@enderror
