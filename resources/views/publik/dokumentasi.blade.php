<x-dynamic-component :component="auth()->check() ? 'app-layout' : 'publik-layout'">
    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-sky-900">Dokumentasi Kegiatan</h1>
            <p class="mt-2 text-sm text-gray-600">Potret kegiatan Senyum Anak Nusantara Chapter Kediri.</p>

            @if ($dokumentasi->isEmpty())
                <div class="mt-6 rounded-xl border border-dashed border-sky-300 bg-white p-8 text-center text-sm text-gray-500">Belum ada dokumentasi.</div>
            @else
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($dokumentasi as $d)
                        <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                            <img src="{{ asset('storage/'.$d->foto) }}" class="h-52 w-full object-cover" alt="{{ $d->judul }}">
                            <div class="p-4">
                                <p class="text-xs text-sky-600">{{ $d->proker->nama_proker ?? 'Umum' }} · {{ $d->tanggal->format('d/m/Y') }}</p>
                                <p class="mt-1 font-bold text-gray-900">{{ $d->judul }}</p>
                                @if ($d->deskripsi)
                                    <p class="mt-1 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($d->deskripsi, 120) }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6">{{ $dokumentasi->links() }}</div>
            @endif
        </div>
    </div>
</x-dynamic-component>