<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Senyum Anak Nusantara Chapter Kediri</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-800 bg-sky-50 min-h-screen flex flex-col">

    <x-publik-navbar />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="bg-sky-900 text-sky-100">
        <div class="max-w-6xl mx-auto px-4 py-8 text-center text-sm">
            <p class="font-semibold">Komunitas Senyum Anak Nusantara Chapter Kediri</p>
            <p class="mt-1 text-sky-300">&copy; {{ date('Y') }} Seluruh hak dilindungi.</p>
        </div>
    </footer>
</body>
</html>