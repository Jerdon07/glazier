<x-auth-layout title="Create account">
    <form action="/register" method="post" class="rounded-box border border-base-300 bg-base-100 p-6">
        @csrf

        <h1 class="text-lg font-semibold">Create your account</h1>
        <p class="mb-6 text-sm text-base-content/70">Get notified when new flavours hit the counter.</p>

        <div class="space-y-4">
            <x-field name="name" label="Name">
                <input type="text" name="name" id="name" autocomplete="name" value="{{ old('name') }}" placeholder="Juan dela Cruz" required
                    class="input w-full @error('name') input-error @enderror" />
            </x-field>

            <x-field name="email" label="Email">
                <input type="email" name="email" id="email" autocomplete="email" value="{{ old('email') }}" placeholder="you@example.com" required
                    class="input w-full @error('email') input-error @enderror" />
            </x-field>

            <x-field name="password" label="Password">
                <input type="password" name="password" id="password" autocomplete="new-password" placeholder="••••••••" required
                    class="input w-full @error('password') input-error @enderror" />
            </x-field>
        </div>

        <button data-test="register-button" class="btn btn-primary mt-6 w-full">Register</button>
    </form>

    <p class="mt-4 text-center text-sm text-base-content/70">
        Already have an account? <a href="/login" class="link font-medium text-base-content">Sign in</a>
    </p>
</x-auth-layout>
