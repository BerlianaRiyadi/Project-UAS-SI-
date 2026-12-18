<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Donasi</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Ringkasan -->
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <p class="text-xs text-gray-500">Total donasi berhasil</p>
                    <p class="mt-1 text-2xl font-bold text-sky-700">Rp {{ number_format($totalBerhasil, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <p class="text-xs text-gray-500">Jumlah donasi berhasil</p>
                    <p class="mt-1 text-2xl font-bold text-green-600">{{ $jumlahBerhasil }}</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <p class="text-xs text-gray-500">Menunggu pembayaran</p>
                    <p class="mt-1 text-2xl font-bold text-yellow-600">{{ $jumlahPending }}</p>
                </div>
            </div>

            <!-- Filter -->
            <form method="GET" action="{{ route('bendahara.donasi.index') }}" class="mt-6 grid gap-3 rounded-xl bg-white p-4 shadow-sm md:grid-cols-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email donatur"
                    class="rounded-lg border-gray-300 text-sm focus:border-sky-400 focus:ring-sky-400">

                <select name="kampanye_id" class="rounded-lg border-gray-300 text-sm focus:border-sky-400 focus:ring-sky-400">
                    <option value="">Semua kampanye</option>
                    @foreach ($daftarKampanye as $k)
                        <option value="{{ $k->kampanye_id }}" @selected(request('kampanye_id') == $k->kampanye_id)>{{ $k->judul }}</option>
                    @endforeach
                </select>

                <select name="status" class="rounded-lg border-gray-300 text-sm focus:border-sky-400 focus:ring-sky-400">
                    <option value="">Semua status</option>
                    @foreach (['berhasil', 'pending', 'gagal', 'kedaluwarsa'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600">Terapkan</button>
                    <a href="{{ route('bendahara.donasi.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
                </div>
            </form>

            <!-- Tabel -->
            <div class="mt-6 overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Donatur</th>
                            <th class="px-4 py-3">Kampanye</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">No. Pesanan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($donasi as $d)
                            <tr>
                                <td class="px-4 py-3">{{ $donasi->firstItem() + $loop->index }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $d->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium">
                                        {{ $d->nama_donatur }}
                                        @if ($d->is_anonim)
                                            <span class="ms-1 rounded bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-500">Anonim</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $d->email }}</p>
                                    @if ($d->no_hp)<p class="text-xs text-gray-500">{{ $d->no_hp }}</p>@endif
                                </td>
                                <td class="px-4 py-3">{{ $d->kampanye->judul ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($d->nominal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $d->pembayaran->metode ?? '-' }}</td>
                                <td class="px-4 py-3"><x-status-bayar :status="$d->pembayaran->status ?? 'pending'" /></td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $d->pembayaran->order_id ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Tidak ada data donasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $donasi->links() }}</div>
        </div>
    </div>
</x-app-layout>