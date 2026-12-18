<x-dynamic-component :component="auth()->check() ? 'app-layout' : 'publik-layout'">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan</h2>
    </x-slot>

    @php
        $warnaJenis = ['kegiatan' => 'bg-sky-100 text-sky-700', 'keuangan' => 'bg-green-100 text-green-700', 'tahunan' => 'bg-purple-100 text-purple-700'];
    @endphp

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @guest
                <h1 class="text-2xl font-bold text-sky-900">Laporan</h1>
                <p class="mt-1 text-gray-600">Laporan kegiatan, keuangan, dan tahunan Komunitas Senyum Anak Nusantara Chapter Kediri.</p>
            @endguest

            <!-- Filter jenis -->
            <div class="mt-5 flex flex-wrap gap-2">
                @foreach ([null => 'Semua', 'kegiatan' => 'Kegiatan', 'keuangan' => 'Keuangan', 'tahunan' => 'Tahunan'] as $nilai => $label)
                    <a href="{{ route('laporan.index', $nilai ? ['jenis' => $nilai] : []) }}"
                       class="rounded-lg px-4 py-1.5 text-sm font-semibold transition
                              {{ request('jenis') == $nilai ? 'bg-sky-500 text-white' : 'bg-white text-sky-700 border border-sky-200 hover:bg-sky-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            @if ($laporan->isEmpty())
                <div class="mt-8 rounded-2xl border border-dashed border-sky-300 bg-white p-10 text-center text-gray-500">
                    Belum ada laporan yang dipublikasikan.
                </div>
            @else
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($laporan as $l)
                        <article class="flex flex-col rounded-2xl border border-sky-100 bg-white p-5 shadow-sm">
                            <span class="self-start rounded-full px-3 py-1 text-xs font-semibold {{ $warnaJenis[$l->jenis] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($l->jenis) }}</span>
                            <h3 class="mt-3 font-bold text-gray-900">{{ $l->judul }}</h3>
                            <p class="mt-1 text-xs text-gray-500">
                                @if ($l->periode) Periode: {{ $l->periode }} &middot; @endif
                                Diperbarui {{ $l->updated_at->format('d/m/Y') }}
                            </p>
                            @if ($l->isi)
                                <p class="mt-3 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit(strip_tags($l->isi), 120) }}</p>
                            @endif
                            <div class="mt-auto flex gap-2 pt-4">
                                <a href="{{ route('laporan.show', $l) }}" class="rounded-lg bg-sky-500 px-4 py-2 text-xs font-semibold text-white hover:bg-sky-600">Baca</a>
                                @if ($l->file)
                                    <a href="{{ asset('storage/'.$l->file) }}" target="_blank" class="rounded-lg border border-sky-200 px-4 py-2 text-xs font-semibold text-sky-700 hover:bg-sky-50">Unduh PDF</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-6">{{ $laporan->links() }}</div>
            @endif
        </div>
    </div>
</x-dynamic-component>