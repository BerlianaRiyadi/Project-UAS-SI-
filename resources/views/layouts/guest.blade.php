<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10 bg-gradient-to-br from-sky-100 via-sky-50 to-blue-200">

            <!-- Judul -->
            <a href="/" class="text-center mb-6">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-sky-500 text-white text-2xl font-bold shadow-lg">
                    SAN
                </div>
                <h1 class="mt-3 text-xl font-bold text-sky-900">Senyum Anak Nusantara</h1>
                <p class="text-sm text-sky-700">Chapter Kediri</p>
            </a>

            <!-- Kartu -->
            <div class="w-full sm:max-w-md px-8 py-8 bg-white shadow-xl border border-sky-100 rounded-2xl">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-sky-700">&copy; {{ date('Y') }} Komunitas Senyum Anak Nusantara Chapter Kediri</p>
        </div>
    </body>
</html>