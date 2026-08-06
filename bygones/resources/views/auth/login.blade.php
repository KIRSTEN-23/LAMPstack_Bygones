<x-guest-layout>

    <div class="mb-8">

        <nav class="grid grid-cols-2 rounded-xl bg-gray-100 p-1 dark:bg-gray-800">

            <a
                href="{{ route('login') }}"
                class="rounded-lg bg-white px-4 py-3 text-center text-sm font-semibold shadow-sm dark:bg-gray-900">
                Login
            </a>

            <a
                href="{{ route('register') }}"
                class="rounded-lg px-4 py-3 text-center text-sm font-medium text-gray-500 transition hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                Register
            </a>

        </nav>

    </div>

    <div class="mb-8">

        <h2 class="text-2xl font-semibold">
            Welcome back
        </h2>

        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            Sign in to continue your journey.
        </p>

    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">

        @csrf

        <div>

            <x-input-label
                for="email"
                :value="__('Email')" />

            <x-text-input
                id="email"
                class="mt-2 block w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username" />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <div>

            <div class="flex items-center justify-between">

                <x-input-label
                    for="password"
                    :value="__('Password')" />

                @if (Route::has('password.request'))

                    <a
                        href="{{ route('password.request') }}"
                        class="text-sm text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">

                        Forgot password?

                    </a>

                @endif

            </div>

            <x-text-input
                id="password"
                class="mt-2 block w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password" />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2" />

        </div>

        <label
            for="remember_me"
            class="flex items-center gap-3">

            <input
                id="remember_me"
                type="checkbox"
                name="remember">

            <span class="text-sm">
                Remember me
            </span>

        </label>

        <button
            type="submit"
            class="w-full rounded-xl bg-black px-4 py-3 text-sm font-semibold text-white transition hover:opacity-90 dark:bg-white dark:text-black">

            Sign In

        </button>

    </form>

</x-guest-layout>