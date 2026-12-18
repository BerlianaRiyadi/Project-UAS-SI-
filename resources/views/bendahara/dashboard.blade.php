<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Bendahara</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-gray-700">Halo, <strong>{{ Auth::user()->nama }}</strong>. Berikut ringkasan keuangan.</p>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-stat-card label="Total donasi berhasil" :nilai="'Rp '.number_format($totalDonasi, 0, ',', '.')" />
                <x-stat-card label="Total pengeluaran" :nilai="'Rp '.number_format($totalPengeluaran, 0, ',', '.')" warna="text-red-600" />
                <x-stat-card label="Saldo keseluruhan" :nilai="'Rp '.number_format($totalDonasi - $totalPengeluaran, 0, ',', '.')" warna="text-green-600" />
                <x-stat-card label="Menunggu pembayaran" :nilai="$pending" warna="text-yellow-600" />
            </div>

            <h3 class="mt-8 mb-2 font-semibold text-sky-900">Donasi Terbaru</h3>
            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Donatur</th>
                            <th class="px-4 py-3">Kampanye</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($terbaru as $d)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $d->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">{{ $d->nama_donatur }}</td>
                                <td class="px-4 py-3">{{ $d->kampanye->judul ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($d->nominal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3"><x-status-bayar :status="$d->pembayaran->status ?? 'pending'" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada donasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('bendahara.donasi.index') }}" class="mt-3 inline-block text-sm text-sky-600 underline">Lihat semua riwayat donasi</a>
        </div>
    </div>
</x-app-layout>