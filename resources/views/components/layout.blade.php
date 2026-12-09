@props([
    'title' => null,
    'width' => 'max-w-6xl',
])

<x-base :title="$title">
    <body class="min-h-screen bg-base-200 text-base-content antialiased">
        <x-nav />

        <div class="lg:flex">
            @can('is-owner')
                <aside class="hidden w-56 shrink-0 border-r border-base-300 bg-base-100 lg:block">
                    <nav class="sticky top-16 p-3" aria-label="Back office">
                        <p class="px-3 pb-2 pt-1 text-xs font-semibold uppercase tracking-wider text-base-content/50">Back office</p>
                        <ul class="menu w-full gap-1 p-0">
                            @foreach ([
                                ['dashboard', 'dashboard', 'layout-dashboard', 'Dashboard'],
                                ['products.index', 'products.*', 'donut', 'Products'],
                                ['ingredients.index', 'ingredients.*', 'wheat', 'Ingredients'],
                            ] as [$route, $pattern, $icon, $label])
                                <li>
                                    <a href="{{ route($route) }}" @class(['menu-active' => request()->routeIs($pattern)])>
                                        <x-dynamic-component :component="'lucide-' . $icon" class="size-4" />
                                        {{ $label }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </aside>
            @endcan

            <main @class(['mx-auto w-full flex-1 px-4 py-6 md:px-8 md:py-8', $width, 'pb-24 lg:pb-8' => auth()->check()])>
                {{ $slot }}
            </main>
        </div>

        {{-- Mobile tab bar --}}
        @auth
            <nav class="dock dock-sm border-t border-base-300 bg-base-100 lg:hidden" aria-label="Primary">
                @can('is-owner')
                    <a href="{{ route('dashboard') }}" @class(['dock-active' => request()->routeIs('dashboard')])>
                        <x-lucide-layout-dashboard class="size-5" />
                        <span class="dock-label">Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('home') }}" @class(['dock-active' => request()->routeIs('home')])>
                        <x-lucide-store class="size-5" />
                        <span class="dock-label">Shop</span>
                    </a>
                @endcan
                <a href="{{ route('products.index') }}" @class(['dock-active' => request()->routeIs('products.*')])>
                    <x-lucide-donut class="size-5" />
                    <span class="dock-label">{{ auth()->user()->can('is-owner') ? 'Products' : 'Menu' }}</span>
                </a>
                @can('is-owner')
                    <a href="{{ route('ingredients.index') }}" @class(['dock-active' => request()->routeIs('ingredients.*')])>
                        <x-lucide-wheat class="size-5" />
                        <span class="dock-label">Ingredients</span>
                    </a>
                @endcan
                <button type="submit" form="logout-form">
                    <x-lucide-log-out class="size-5" />
                    <span class="dock-label">Log out</span>
                </button>
            </nav>
        @endauth

        @session('message')
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 3000)"
                x-show="show"
                x-transition.opacity
                class="toast toast-end toast-top z-50"
                role="status"
            >
                <div class="alert alert-success">
                    <x-lucide-circle-check class="size-5" />
                    <span>{{ $value }}</span>
                </div>
            </div>
        @endsession
    </body>
</x-base>
