<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Dokumentasi</h2>
            <a href="{{ route('pengurus.dokumentasi.create') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600 transition">+ Tambah Dokumentasi</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            @if ($dokumentasi->isEmpty())
                <div class="rounded-xl border border-dashed border-sky-300 bg-white p-8 text-center text-sm text-gray-500">Belum ada dokumentasi.</div>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($dokumentasi as $d)
                        <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                            <img src="{{ asset('storage/'.$d->foto) }}" class="h-44 w-full object-cover" alt="{{ $d->judul }}">
                            <div class="p-4">
                                <p class="text-xs text-sky-600">{{ $d->proker->nama_proker ?? 'Umum' }} · {{ $d->tanggal->format('d/m/Y') }}</p>
                                <p class="mt-1 font-bold text-gray-900">{{ $d->judul }}</p>
                                <div class="mt-3 flex items-center gap-2">
                                    <a href="{{ route('pengurus.dokumentasi.edit', $d) }}" class="rounded-md bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-200">Ubah</a>
                                    <form method="POST" action="{{ route('pengurus.dokumentasi.destroy', $d) }}" onsubmit="return confirm('Hapus dokumentasi ini?')">
                                        @csrf @method('DELETE')
                                        <button class="rounded-md bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-5">{{ $dokumentasi->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>