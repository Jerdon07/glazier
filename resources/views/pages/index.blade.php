<x-layout>
    <div class="space-y-8 py-4 md:py-10">
        <section class="grid items-center gap-8 rounded-3xl border border-base-content/10 bg-base-100 p-6 shadow-sm md:grid-cols-[1.15fr_0.85fr] md:p-10">
            <div class="flex flex-col items-start gap-5">
                <div class="badge badge-outline gap-2 px-3 py-3">
                    <span class="size-2 rounded-full bg-success"></span>
                    Simple doughnut shop management
                </div>

                <div class="space-y-3">
                    <h1 class="max-w-xl text-4xl font-black tracking-tight md:text-6xl">
                        Run your doughnut shop with less guesswork.
                    </h1>
                    <p class="max-w-xl text-base text-base-content/70 md:text-lg">
                        Keep products, ingredients, and recipes in one clear place, so every batch stays consistent.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            Open Dashboard
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-ghost">
                            View Products
                        </a>
                    @else
                        <a href="{{ route('register.create') }}" class="btn btn-primary">
                            Get Started
                        </a>
                        <a href="{{ route('sessions.create') }}" class="btn btn-ghost">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>

            <div class="relative mx-auto aspect-square w-full max-w-sm">
                <div class="absolute inset-8 rounded-full bg-primary/10"></div>
                <div class="absolute inset-0 grid place-items-center">
                    <div class="flex size-56 flex-col items-center justify-center gap-4 rounded-full border border-base-content/10 bg-base-100 shadow-xl md:size-64">
                        <div class="grid size-20 place-items-center rounded-full bg-primary text-primary-content">
                            <x-lucide-donut class="size-11" />
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-base-content/60">Your shop, organized</p>
                            <p class="text-xl font-bold">Glazier</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-3">
            <article class="card border border-base-content/10 bg-base-100 shadow-sm">
                <div class="card-body">
                    <div class="grid size-10 place-items-center rounded-xl bg-primary/10 text-primary">
                        <span class="text-lg font-bold">01</span>
                    </div>
                    <h2 class="card-title">Manage products</h2>
                    <p class="text-sm text-base-content/70">
                        Add prices, descriptions, and availability in a simple product catalog.
                    </p>
                </div>
            </article>

            <article class="card border border-base-content/10 bg-base-100 shadow-sm">
                <div class="card-body">
                    <div class="grid size-10 place-items-center rounded-xl bg-secondary/10 text-secondary">
                        <span class="text-lg font-bold">02</span>
                    </div>
                    <h2 class="card-title">Track ingredients</h2>
                    <p class="text-sm text-base-content/70">
                        Keep units, stock quantities, and costs ready for every recipe.
                    </p>
                </div>
            </article>

            <article class="card border border-base-content/10 bg-base-100 shadow-sm">
                <div class="card-body">
                    <div class="grid size-10 place-items-center rounded-xl bg-accent/10 text-accent">
                        <span class="text-lg font-bold">03</span>
                    </div>
                    <h2 class="card-title">Understand costs</h2>
                    <p class="text-sm text-base-content/70">
                        See which products are profitable and make better pricing decisions.
                    </p>
                </div>
            </article>
        </section>
    </div>
</x-layout>