<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Beranda Donatur</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-gray-700">Halo, <strong>{{ Auth::user()->nama }}</strong>. Terima kasih sudah menjadi bagian dari Senyum Anak Nusantara.</p>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <x-stat-card label="Total donasi Anda" :nilai="'Rp '.number_format($totalSaya, 0, ',', '.')" />
                <x-stat-card label="Jumlah donasi berhasil" :nilai="$jumlahSaya" warna="text-green-600" />
            </div>

            <h3 class="mt-8 mb-2 font-semibold text-sky-900">Kampanye yang Sedang Berjalan</h3>
            @if ($kampanyeAktif->isEmpty())
                <div class="rounded-xl border border-dashed border-sky-300 bg-white p-6 text-sm text-gray-500">Belum ada kampanye aktif saat ini.</div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($kampanyeAktif as $k)
                        <div class="rounded-xl bg-white p-5 shadow-sm">
                            <p class="text-xs font-semibold text-sky-600">{{ $k->proker->nama_proker ?? '' }}</p>
                            <p class="mt-1 font-bold text-gray-900">{{ $k->judul }}</p>
                            <a href="{{ route('donatur.donasi.create', $k) }}" class="mt-3 inline-block rounded-lg bg-sky-500 px-4 py-2 text-xs font-semibold text-white hover:bg-sky-600">Donasi Sekarang</a>
                        </div>
                    @endforeach
                </div>
            @endif

            <h3 class="mt-8 mb-2 font-semibold text-sky-900">Donasi Terakhir Anda</h3>
            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kampanye</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($terbaru as $d)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $d->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">{{ $d->kampanye->judul ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($d->nominal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3"><x-status-bayar :status="$d->pembayaran->status ?? 'pending'" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Anda belum pernah berdonasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('donatur.riwayat.index') }}" class="mt-3 inline-block text-sm text-sky-600 underline">Lihat semua riwayat</a>
        </div>
    </div>
</x-app-layout>