<x-dynamic-component :component="auth()->check() ? 'app-layout' : 'publik-layout'">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('laporan.index') }}" class="text-sm text-sky-600 underline">&larr; Kembali ke daftar laporan</a>

            <div class="mt-4 rounded-2xl border border-sky-100 bg-white p-6 shadow-sm">
                <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">{{ ucfirst($laporan->jenis) }}</span>
                <h1 class="mt-3 text-2xl font-bold text-gray-900">{{ $laporan->judul }}</h1>
                <p class="mt-1 text-sm text-gray-500">
                    @if ($laporan->periode) Periode: {{ $laporan->periode }} &middot; @endif
                    Diperbarui {{ $laporan->updated_at->format('d/m/Y') }}
                </p>

                @if ($laporan->isi)
                    <div class="mt-6 text-sm leading-relaxed text-gray-700">{!! nl2br(e($laporan->isi)) !!}</div>
                @endif

                @if ($laporan->file)
                    <a href="{{ asset('storage/'.$laporan->file) }}" target="_blank"
                       class="mt-6 inline-block rounded-lg bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-600">Unduh Laporan (PDF)</a>
                @endif
            </div>
        </div>
    </div>
</x-dynamic-component>