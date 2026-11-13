<x-base>
    <body class="bg-base-200 text-base-content min-h-screen">
        <x-nav></x-nav>

        <main class="max-w-5xl mx-auto p-4 md:p-6 lg:p-8">
            {{ $slot }}
        </main>

        @session('message')
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 3000)"
                x-show="show"
                class="toast toast-center"
            >
                <div class="alert alert-success">{{ $value }}</div>
            </div>
    @endsession
    </body>
</x-base>