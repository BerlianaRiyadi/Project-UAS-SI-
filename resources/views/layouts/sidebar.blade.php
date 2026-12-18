@php
    // [label, nama route, pola route aktif]
    $menus = match (Auth::user()->role) {
        'pengurus' => [
            ['Beranda', 'pengurus.dashboard', 'pengurus.dashboard'],
            ['Kelola Profil', 'pengurus.profil.edit', 'pengurus.profil.*'],
            ['Kelola Struktur', 'pengurus.struktur.index', 'pengurus.struktur.*'],
            ['Kelola Dokumentasi', 'pengurus.dokumentasi.index', 'pengurus.dokumentasi.*'],
            ['Kelola Proker', 'pengurus.proker.index', 'pengurus.proker.*'],
            ['Kelola Kampanye Sosial', 'pengurus.kampanye.index', 'pengurus.kampanye.*'],
            ['Kelola User', 'pengurus.user.index', 'pengurus.user.*'],
        ],
        'bendahara' => [
            ['Beranda', 'bendahara.dashboard', 'bendahara.dashboard'],
            ['Riwayat Donasi', 'bendahara.donasi.index', 'bendahara.donasi.*'],
            ['Kelola Pengeluaran', 'bendahara.pengeluaran.index', 'bendahara.pengeluaran.*'],
            ['Alihkan Sisa Dana', 'bendahara.alih-dana.index', 'bendahara.alih-dana.*'],
            ['Kelola Laporan', 'bendahara.laporan.index', 'bendahara.laporan.*'],
        ],
        default => [
            ['Beranda', 'donatur.dashboard', 'donatur.dashboard'],
            ['Kampanye Sosial', 'home', 'home'],
            ['Dokumentasi', 'dokumentasi', 'dokumentasi'],
            ['Laporan', 'laporan.index', 'laporan.*'],
            ['Riwayat Donasi', 'donatur.riwayat.index', 'donatur.riwayat.*'],
            ['Kelola Profil', 'profile.edit', 'profile.*'],
        ],
    };
@endphp

<!-- Latar gelap saat sidebar terbuka di layar kecil -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 top-16 z-10 bg-black/30 md:hidden" style="display:none"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed top-16 bottom-0 left-0 z-20 w-64 transform overflow-y-auto border-r border-sky-100 bg-white transition-transform md:static md:min-h-[calc(100vh-4rem)] md:translate-x-0">
    <div class="px-4 pt-5 pb-2 text-xs font-semibold uppercase tracking-widest text-sky-600">
        Menu {{ ucfirst(Auth::user()->role) }}
    </div>

    <nav class="space-y-1 px-3 pb-6">
        @foreach ($menus as [$label, $rute, $pola])
            @if ($rute)
                <a href="{{ route($rute) }}"
                   class="block rounded-lg px-4 py-2.5 text-sm font-medium transition
                          {{ request()->routeIs($pola) ? 'bg-sky-100 text-sky-800' : 'text-gray-700 hover:bg-sky-50' }}">
                    {{ $label }}
                </a>
            @else
                <span class="flex cursor-not-allowed items-center justify-between rounded-lg px-4 py-2.5 text-sm font-medium text-gray-400">
                    {{ $label }}
                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-400">segera</span>
                </span>
            @endif
        @endforeach
    </nav>
</aside>