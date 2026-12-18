@php
    $menu = [
        ['Tentang Kami', route('tentang'), request()->routeIs('tentang')],
        ['Dokumentasi', route('dokumentasi'), request()->routeIs('dokumentasi')],
        ['Kampanye', route('home').'#kampanye', false],
        ['Program Kerja', route('home').'#proker', false],
        ['Laporan', route('laporan.index'), request()->routeIs('laporan.*')],
    ];
@endphp

<header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-sky-100">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-500 text-white text-sm font-bold">SAN</span>
            <span class="font-bold text-sky-900 leading-tight">Senyum Anak Nusantara<br><span class="text-xs font-medium text-sky-600">Chapter Kediri</span></span>
        </a>

        <nav class="flex items-center gap-2 text-sm font-semibold">
            @foreach ($menu as [$label, $url, $aktif])
                <a href="{{ $url }}"
                   class="hidden sm:inline px-3 py-2 hover:text-sky-600 {{ $aktif ? 'text-sky-600 border-b-2 border-sky-500' : 'text-sky-800' }}">
                    {{ $label }}
                </a>
            @endforeach

            @auth
                <a href="{{ route('dashboard') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-white hover:bg-sky-600 transition">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-3 py-2 text-sky-800 hover:text-sky-600">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-white hover:bg-sky-600 transition">Daftar</a>
            @endauth
        </nav>
    </div>
</header>