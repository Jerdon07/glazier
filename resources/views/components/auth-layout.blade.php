@props([
    'title' => null,
])

<x-base :title="$title">
    <body class="grid min-h-screen place-items-center bg-base-200 px-4 py-10 text-base-content antialiased">
        <main class="w-full max-w-sm">
            <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-2 font-bold tracking-tight">
                <span class="grid size-9 place-items-center rounded-field bg-primary text-primary-content">
                    <x-lucide-donut class="size-5" />
                </span>
                <span class="text-xl">Glazier</span>
            </a>

            {{ $slot }}
        </main>
    </body>
</x-base>
