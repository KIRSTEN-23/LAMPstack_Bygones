<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Bygones') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-900 antialiased dark:bg-gray-950 dark:text-white">

    <main class="flex min-h-screen items-center justify-center px-4 py-8">

        <div class="w-full max-w-md">

            <div class="mb-8 text-center">

                <a href="/" class="inline-flex flex-col items-center gap-2">

                    <div
                        class="flex h-16 w-16 items-center justify-center rounded-2xl bg-black text-xl font-semibold text-white dark:bg-white dark:text-black">
                        BG
                    </div>

                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight">
                            Bygones
                        </h1>

                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Restore trust through consistent action.
                        </p>
                    </div>

                </a>

            </div>

            <div
                class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">

                {{ $slot }}

            </div>

        </div>

    </main>

</body>
</html>