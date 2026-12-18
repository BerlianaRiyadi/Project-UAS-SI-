<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Pengurus</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-gray-700">Halo, <strong>{{ Auth::user()->nama }}</strong>. Berikut ringkasan komunitas.</p>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <x-stat-card label="Total proker" :nilai="$jumlahProker" />
                <x-stat-card label="Proker berjalan" :nilai="$prokerBerjalan" warna="text-green-600" />
                <x-stat-card label="Kampanye aktif" :nilai="$kampanyeAktif" warna="text-sky-700" />
                <x-stat-card label="Pengguna terdaftar" :nilai="$jumlahUser" warna="text-purple-600" />
                <x-stat-card label="Laporan dipublikasikan" :nilai="$laporanTerbit" warna="text-yellow-600" />
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('pengurus.proker.create') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600">+ Tambah Proker</a>
                <a href="{{ route('pengurus.kampanye.create') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600">+ Tambah Kampanye</a>
            </div>
        </div>
    </div>
</x-app-layout>