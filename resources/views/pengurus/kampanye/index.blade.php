<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Kampanye Sosial</h2>
            <a href="{{ route('pengurus.kampanye.create') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600 transition">+ Tambah Kampanye</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
            @endif

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Gambar</th>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Proker</th>
                            <th class="px-4 py-3">Target</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($kampanye as $k)
                            @php $status = $k->status_kampanye; @endphp
                            <tr>
                                <td class="px-4 py-3">{{ $kampanye->firstItem() + $loop->index }}</td>
                                <td class="px-4 py-3">
                                    @if ($k->gambar)
                                        <img src="{{ asset('storage/'.$k->gambar) }}" alt="" class="h-12 w-20 rounded object-cover">
                                    @else
                                        <div class="flex h-12 w-20 items-center justify-center rounded bg-sky-100 text-xs text-sky-400">-</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $k->judul }}</td>
                                <td class="px-4 py-3">{{ $k->proker->nama_proker ?? '-' }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($k->target_dana, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $k->tanggal_mulai->format('d/m/Y') }} - {{ $k->tanggal_selesai->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $label = ['draf' => 'Draf', 'belum_dibuka' => 'Belum dibuka', 'aktif' => 'Aktif', 'selesai' => 'Selesai', 'ditutup' => 'Ditutup'][$status];
                                        $warna = [
                                            'draf' => 'bg-yellow-100 text-yellow-700',
                                            'belum_dibuka' => 'bg-sky-100 text-sky-700',
                                            'aktif' => 'bg-green-100 text-green-700',
                                            'selesai' => 'bg-gray-200 text-gray-700',
                                            'ditutup' => 'bg-red-100 text-red-700',
                                        ][$status];
                                    @endphp
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $warna }}">{{ $label }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('pengurus.kampanye.edit', $k) }}" class="rounded-md bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-200">Ubah</a>
                                        <form method="POST" action="{{ route('pengurus.kampanye.destroy', $k) }}" onsubmit="return confirm('Hapus kampanye ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada kampanye sosial.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $kampanye->links() }}</div>
        </div>
    </div>
</x-app-layout>