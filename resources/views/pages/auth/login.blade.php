<x-auth-layout title="Sign in">
    <form action="/login" method="post" class="rounded-box border border-base-300 bg-base-100 p-6">
        @csrf

        <h1 class="text-lg font-semibold">Welcome back</h1>
        <p class="mb-6 text-sm text-base-content/70">Sign in to see today's menu.</p>

        <div class="space-y-4">
            <x-field name="email" label="Email">
                <input type="email" name="email" id="email" autocomplete="email" value="{{ old('email') }}" placeholder="you@example.com" required
                    class="input w-full @error('email') input-error @enderror" />
            </x-field>

            <x-field name="password" label="Password">
                <input type="password" name="password" id="password" autocomplete="current-password" placeholder="••••••••" required
                    class="input w-full @error('password') input-error @enderror" />
            </x-field>
        </div>

        <button class="btn btn-primary mt-6 w-full">Login</button>
    </form>

    <p class="mt-4 text-center text-sm text-base-content/70">
        New here? <a href="/register" class="link font-medium text-base-content">Create an account</a>
    </p>
</x-auth-layout>
