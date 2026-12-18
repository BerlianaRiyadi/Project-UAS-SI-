<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Struktur</h2>
            <a href="{{ route('pengurus.struktur.create') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600 transition">+ Tambah Anggota</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">Urutan</th>
                            <th class="px-4 py-3">Foto</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Jabatan</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($struktur as $s)
                            <tr>
                                <td class="px-4 py-3">{{ $s->urutan }}</td>
                                <td class="px-4 py-3">
                                    @if ($s->foto)
                                        <img src="{{ asset('storage/'.$s->foto) }}" class="h-10 w-10 rounded-full object-cover" alt="">
                                    @else
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-100 text-xs font-bold text-sky-700">{{ strtoupper(substr($s->nama, 0, 1)) }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $s->nama }}</td>
                                <td class="px-4 py-3">{{ $s->jabatan }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('pengurus.struktur.edit', $s) }}" class="rounded-md bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-200">Ubah</a>
                                        <form method="POST" action="{{ route('pengurus.struktur.destroy', $s) }}" onsubmit="return confirm('Hapus anggota ini?')">
                                            @csrf @method('DELETE')
                                            <button class="rounded-md bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada data struktur.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>