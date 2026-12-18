<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Laporan</h2>
            <a href="{{ route('bendahara.laporan.create') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600 transition">+ Tambah Laporan</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ route('bendahara.laporan.index') }}" class="mb-4 flex flex-wrap items-center gap-3">
                <select name="jenis" class="rounded-lg border-gray-300 text-sm focus:border-sky-400 focus:ring-sky-400">
                    <option value="">Semua jenis</option>
                    @foreach (['kegiatan', 'keuangan', 'tahunan'] as $j)
                        <option value="{{ $j }}" @selected(request('jenis') === $j)>{{ ucfirst($j) }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-lg border-gray-300 text-sm focus:border-sky-400 focus:ring-sky-400">
                    <option value="">Semua status</option>
                    <option value="draf" @selected(request('status') === 'draf')>Draf</option>
                    <option value="dipublikasikan" @selected(request('status') === 'dipublikasikan')>Dipublikasikan</option>
                </select>
                <button type="submit" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600">Terapkan</button>
                <a href="{{ route('bendahara.laporan.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
            </form>

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">File</th>
                            <th class="px-4 py-3">Diperbarui</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($laporan as $l)
                            <tr>
                                <td class="px-4 py-3">{{ $laporan->firstItem() + $loop->index }}</td>
                                <td class="px-4 py-3">{{ ucfirst($l->jenis) }}</td>
                                <td class="px-4 py-3 font-medium">{{ $l->judul }}</td>
                                <td class="px-4 py-3">{{ $l->periode ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $l->status === 'dipublikasikan' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $l->status === 'dipublikasikan' ? 'Dipublikasikan' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($l->file)
                                        <a href="{{ asset('storage/'.$l->file) }}" target="_blank" class="text-sky-600 underline">PDF</a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $l->updated_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('bendahara.laporan.edit', $l) }}" class="rounded-md bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-200">Ubah</a>
                                        <form method="POST" action="{{ route('bendahara.laporan.destroy', $l) }}" onsubmit="return confirm('Hapus laporan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada laporan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $laporan->links() }}</div>
        </div>
    </div>
</x-app-layout>