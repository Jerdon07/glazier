<header class="sticky top-0 z-30 border-b border-base-300 bg-base-100/95 backdrop-blur">
    <div class="flex h-16 items-center gap-4 px-4 md:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold tracking-tight">
            <span class="grid size-8 place-items-center rounded-field bg-primary text-primary-content">
                <x-lucide-donut class="size-5" />
            </span>
            <span class="text-lg">Glazier</span>
        </a>

        {{-- Customer / guest top links (owner uses the sidebar) --}}
        @auth
            @cannot('is-owner')
                <nav class="ml-4 hidden items-center gap-1 md:flex" aria-label="Primary">
                    <a href="{{ route('home') }}" @class(['btn btn-ghost btn-sm', 'btn-active' => request()->routeIs('home')])>Shop</a>
                    <a href="{{ route('products.index') }}" @class(['btn btn-ghost btn-sm', 'btn-active' => request()->routeIs('products.*')])>Menu</a>
                </nav>
            @endcannot
        @endauth

        <div class="ml-auto flex items-center gap-2">
            @guest
                <a href="{{ route('sessions.create') }}" class="btn btn-ghost btn-sm">Sign in</a>
                <a href="{{ route('register.create') }}" class="btn btn-primary btn-sm">Create account</a>
            @endguest

            @auth
                <x-notifications-dropdown />

                <div class="dropdown dropdown-end">
                    <button type="button" tabindex="0" class="btn btn-ghost btn-sm gap-2" aria-label="Account menu">
                        <span class="grid size-7 place-items-center rounded-full bg-secondary text-xs font-semibold text-secondary-content">
                            {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
                        </span>
                        <span class="hidden max-w-32 truncate sm:inline">{{ auth()->user()->name }}</span>
                        <x-lucide-chevron-down class="size-4 text-base-content/60" />
                    </button>
                    <ul tabindex="-1" class="menu dropdown-content z-40 mt-2 w-52 rounded-box border border-base-300 bg-base-100 p-2 shadow-lg">
                        <li class="menu-title truncate">{{ auth()->user()->email }}</li>
                        <li>
                            <button type="submit" form="logout-form">
                                <x-lucide-log-out class="size-4" />
                                Log out
                            </button>
                        </li>
                    </ul>
                </div>

                <form action="{{ route('sessions.destroy') }}" method="post" id="logout-form" class="hidden">
                    @csrf
                    @method('delete')
                </form>
            @endauth
        </div>
    </div>
</header>
