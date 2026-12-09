@props([
    'action',
    'method' => 'POST',
    'title',
    'description' => null,
    'submit',
    'cancel',
    'multipart' => false,
])

@php($spoofed = strtoupper($method))

<form
    action="{{ $action }}"
    method="post"
    @if ($multipart) enctype="multipart/form-data" @endif
    class="mx-auto w-full max-w-2xl"
>
    @csrf
    @unless ($spoofed === 'POST')
        @method($spoofed)
    @endunless

    <div class="rounded-box border border-base-300 bg-base-100">
        <div class="border-b border-base-300 px-6 py-4">
            <h1 class="text-lg font-semibold">{{ $title }}</h1>
            @if ($description)
                <p class="text-sm text-base-content/70">{{ $description }}</p>
            @endif
        </div>

        <div class="grid gap-4 p-6 md:grid-cols-2">
            {{ $slot }}
        </div>

        <div class="flex flex-col-reverse gap-2 border-t border-base-300 bg-base-200/50 px-6 py-4 sm:flex-row sm:justify-end">
            <a href="{{ $cancel }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $submit }}</button>
        </div>
    </div>
</form>
