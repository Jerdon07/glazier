<x-layout title="Fresh doughnuts">
    <div class="space-y-8">
        {{-- Shop header: a counter sign, not a marketing hero --}}
        <section class="flex flex-col gap-4 border-b border-base-300 pb-6 md:flex-row md:items-end md:justify-between">
            <div class="space-y-2">
                <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-success">
                    <span class="size-2 rounded-full bg-success"></span>
                    On the counter today
                </p>
                <h1 class="text-3xl font-bold tracking-tight md:text-4xl">Fresh doughnuts, made in small batches.</h1>
                <p class="max-w-xl text-base-content/70">Here's what's ready right now. Sold-out flavours come back with the next batch.</p>
            </div>

            <div class="flex shrink-0 flex-wrap gap-2">
                @auth
                    @can('is-owner')
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            <x-lucide-layout-dashboard class="size-5" />
                            Open Dashboard
                        </a>
                    @endcan
                    <a href="{{ route('products.index') }}" class="btn">
                        <x-lucide-donut class="size-5" />
                        Full menu
                    </a>
                @else
                    <a href="{{ route('register.create') }}" class="btn btn-primary">Create account</a>
                    <a href="{{ route('sessions.create') }}" class="btn">Sign in</a>
                @endauth
            </div>
        </section>

        @if ($products->isEmpty())
            <x-empty-state title="Nothing on the counter right now" icon="clock">
                The next batch is on its way. Check back soon.
            </x-empty-state>
        @else
            {{-- Menu board: a price list that reads like the sign above the counter --}}
            <section aria-labelledby="menu-heading" class="overflow-hidden rounded-box border border-base-300 bg-base-100">
                <h2 id="menu-heading" class="border-b border-base-300 px-6 py-3 text-sm font-semibold uppercase tracking-wider text-base-content/60">Menu</h2>
                <ul class="-mb-px grid md:grid-cols-2">
                    @foreach ($products as $product)
                        <li class="border-b border-base-300 md:odd:border-r">
                            <a
                                @auth href="{{ route('products.show', $product) }}" @else href="{{ route('sessions.create') }}" @endauth
                                class="flex items-center gap-4 px-6 py-4 hover:bg-base-200/60"
                            >
                                <x-product-thumb :product="$product" class="size-16 shrink-0 rounded-field" />
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-baseline gap-2">
                                        <p class="truncate font-semibold">{{ $product->name }}</p>
                                        <span class="min-w-4 flex-1 translate-y-[-3px] border-b border-dotted border-base-content/30" aria-hidden="true"></span>
                                        <x-price :amount="$product->price" class="shrink-0 font-semibold text-primary" />
                                    </div>
                                    @if ($product->description)
                                        <p class="line-clamp-1 text-sm text-base-content/60">{{ $product->description }}</p>
                                    @endif
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-layout>
