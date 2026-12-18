<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Pengeluaran</h2>
            <a href="{{ route('bendahara.pengeluaran.create') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600 transition">+ Tambah Pengeluaran</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <!-- Ringkasan dana per proker -->
            <h3 class="mb-2 font-semibold text-sky-900">Ringkasan Dana per Kampanye</h3>
            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">Kampanye</th>
                            <th class="px-4 py-3 text-right">Donasi Masuk</th>
                            <th class="px-4 py-3 text-right">Alih Dana Masuk</th>
                            <th class="px-4 py-3 text-right">Alih Dana Keluar</th>
                            <th class="px-4 py-3 text-right">Pengeluaran</th>
                            <th class="px-4 py-3 text-right">Dana Tersedia</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($kampanye as $k)
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    {{ $k->judul }}
                                    <p class="text-xs font-normal text-gray-500">{{ $k->proker->nama_proker ?? '' }}</p>
                                </td>
                                <td class="px-4 py-3 text-right">{{ number_format($k->terkumpul, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($k->alih_masuk, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($k->alih_keluar, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($k->total_pengeluaran, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-bold {{ $k->dana_tersedia < 0 ? 'text-red-600' : 'text-sky-700' }}">
                                    {{ number_format($k->dana_tersedia, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Filter -->
            <form method="GET" action="{{ route('bendahara.pengeluaran.index') }}" class="mt-8 flex flex-wrap items-center gap-3">
                <select name="kampanye_id" class="rounded-lg border-gray-300 text-sm focus:border-sky-400 focus:ring-sky-400">
                    <option value="">Semua kampanye</option>
                    @foreach ($kampanye as $k)
                        <option value="{{ $k->kampanye_id }}" @selected(request('kampanye_id') == $k->kampanye_id)>{{ $k->judul }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600">Terapkan</button>
                <a href="{{ route('bendahara.pengeluaran.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
                <span class="ms-auto text-sm text-gray-600">Total ditampilkan: <strong>Rp {{ number_format($totalTampil, 0, ',', '.') }}</strong></span>
            </form>

            <!-- Daftar pengeluaran -->
            <div class="mt-4 overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kampanye</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Bukti</th>
                            <th class="px-4 py-3">Dicatat oleh</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($pengeluaran as $x)
                            <tr>
                                <td class="px-4 py-3">{{ $pengeluaran->firstItem() + $loop->index }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $x->tanggal->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    {{ $x->kampanye->judul ?? '-' }}
                                    <p class="text-xs text-gray-500">{{ $x->kampanye->proker->nama_proker ?? '' }}</p>
                                </td>
                                <td class="px-4 py-3">{{ $x->keterangan }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($x->nominal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    @if ($x->bukti)
                                        <a href="{{ asset('storage/'.$x->bukti) }}" target="_blank" class="text-sky-600 underline">Lihat</a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $x->user->nama ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('bendahara.pengeluaran.edit', $x) }}" class="rounded-md bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-200">Ubah</a>
                                        <form method="POST" action="{{ route('bendahara.pengeluaran.destroy', $x) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada pengeluaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $pengeluaran->links() }}</div>
        </div>
    </div>
</x-app-layout>