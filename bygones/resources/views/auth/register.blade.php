<x-guest-layout>

    <div class="mb-8">

        <nav class="grid grid-cols-2 rounded-xl bg-gray-100 p-1 dark:bg-gray-800">

            <a
                href="{{ route('login') }}"
                class="rounded-lg px-4 py-3 text-center text-sm font-medium text-gray-500 transition hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">

                Login

            </a>

            <a
                href="{{ route('register') }}"
                class="rounded-lg bg-white px-4 py-3 text-center text-sm font-semibold shadow-sm dark:bg-gray-900">

                Register

            </a>

        </nav>

    </div>

    <div class="mb-8">

        <h2 class="text-2xl font-semibold">
            Create your account
        </h2>

        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            Register as a facilitator to begin using Bygones.
        </p>

    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">

        @csrf

        <div>

            <x-input-label for="name" :value="__('Full Name')" />

            <x-text-input
                id="name"
                class="mt-2 block w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus />

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2" />

        </div>

        <div>

            <x-input-label for="email" :value="__('Email')" />

            <x-text-input
                id="email"
                class="mt-2 block w-full"
                type="email"
                name="email"
                :value="old('email')"
                required />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <div>

            <x-input-label :value="__('Select Your Role')" />

            <div class="mt-3 space-y-3">

                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-300 p-4 hover:border-black dark:border-gray-700 dark:hover:border-white">

                    <input
                        type="radio"
                        name="role"
                        value="lead"
                        {{ old('role') == 'lead' ? 'checked' : '' }}
                        required>

                    <div>
                        <div class="font-semibold">
                            Lead / Manager
                        </div>

                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            Oversees participants and manages responsibilities.
                        </div>
                    </div>

                </label>

                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-300 p-4 hover:border-black dark:border-gray-700 dark:hover:border-white">

                    <input
                        type="radio"
                        name="role"
                        value="coach"
                        {{ old('role') == 'coach' ? 'checked' : '' }}>

                    <div>
                        <div class="font-semibold">
                            Coach
                        </div>

                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            Supports and guides apprentices.
                        </div>
                    </div>

                </label>

                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-300 p-4 hover:border-black dark:border-gray-700 dark:hover:border-white">

                    <input
                        type="radio"
                        name="role"
                        value="colleague"
                        {{ old('role') == 'colleague' ? 'checked' : '' }}>

                    <div>
                        <div class="font-semibold">
                            Colleague
                        </div>

                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            Provides workplace feedback and support.
                        </div>
                    </div>

                </label>

            </div>

            <x-input-error
                :messages="$errors->get('role')"
                class="mt-2" />

        </div>

        <div>

            <x-input-label for="password" :value="__('Password')" />

            <x-text-input
                id="password"
                class="mt-2 block w-full"
                type="password"
                name="password"
                required />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2" />

        </div>

        <div>

            <x-input-label
                for="password_confirmation"
                :value="__('Confirm Password')" />

            <x-text-input
                id="password_confirmation"
                class="mt-2 block w-full"
                type="password"
                name="password_confirmation"
                required />

        </div>

        <div class="rounded-xl border border-dashed border-gray-300 p-4 text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">

            <strong>Joining as an apprentice?</strong>

            <p class="mt-2">
                Apprentices are invited to organisations by facilitators. Once invited,
                you'll receive instructions to activate your account.
            </p>

        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-black px-4 py-3 text-sm font-semibold text-white transition hover:opacity-90 dark:bg-white dark:text-black">

            Create Account

        </button>

    </form>

</x-guest-layout>