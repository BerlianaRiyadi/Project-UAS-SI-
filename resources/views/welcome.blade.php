<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Senyum Anak Nusantara Chapter Kediri</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-800 bg-sky-50">

    <x-publik-navbar />

    <!-- Hero -->
    <section class="bg-gradient-to-br from-sky-200 via-sky-100 to-white">
        <div class="max-w-6xl mx-auto px-4 py-16 sm:py-24 text-center">
            <p class="inline-block rounded-full bg-white px-4 py-1 text-xs font-semibold uppercase tracking-widest text-sky-600 shadow-sm">Komunitas Volunteer Anak</p>
            <h1 class="mt-5 text-3xl sm:text-5xl font-extrabold text-sky-900 leading-tight">Bersama Menebar<br>Senyum untuk Anak Nusantara</h1>
            <p class="mt-5 max-w-2xl mx-auto text-sky-800">Setiap donasi Anda membantu program pendidikan dan kepedulian bagi anak-anak di sekolah terpencil dan panti asuhan.</p>
            <a href="#kampanye" class="mt-8 inline-block rounded-xl bg-sky-500 px-8 py-3 font-semibold text-white shadow-lg hover:bg-sky-600 transition">Donasi Sekarang</a>

            <div class="mt-12 grid grid-cols-2 gap-4 max-w-md mx-auto">
                <div class="rounded-2xl bg-white p-4 shadow">
                    <p class="text-xl font-bold text-sky-700">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500">Donasi terkumpul</p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow">
                    <p class="text-xl font-bold text-sky-700">{{ $jumlahDonatur }}</p>
                    <p class="text-xs text-gray-500">Donasi berhasil</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Kampanye Sosial -->
    <section id="kampanye" class="max-w-6xl mx-auto px-4 py-16">
        <h2 class="text-2xl font-bold text-sky-900">Kampanye Sosial</h2>
        <p class="text-gray-600 mt-1">Pilih kampanye yang ingin Anda dukung.</p>

        @if ($kampanye->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-sky-300 bg-white p-10 text-center text-gray-500">
                Belum ada kampanye sosial yang tersedia.
            </div>
        @else
            <div class="mt-8 flex gap-6 overflow-x-auto pb-4 snap-x">
                @foreach ($kampanye as $k)
                    @php
                        $status = $k->status_kampanye;
                        $target = max((int) $k->target_dana, 1);
                        $persen = min(100, round($k->terkumpul / $target * 100));
                        $nonaktif = $status !== 'aktif';
                    @endphp
                    <article class="snap-start shrink-0 w-72 rounded-2xl bg-white shadow-md border border-sky-100 overflow-hidden {{ $nonaktif ? 'opacity-80' : '' }}">
                        <div class="h-40 bg-sky-100 {{ $nonaktif ? 'grayscale' : '' }}">
                            @if ($k->gambar)
                                <img src="{{ asset('storage/'.$k->gambar) }}" alt="{{ $k->judul }}" class="h-full w-full object-cover">
                            @else
                                <div class="h-full flex items-center justify-center text-sky-400 text-sm">Gambar kampanye</div>
                            @endif
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-semibold text-sky-600">{{ $k->proker->nama_proker ?? '' }}</p>
                            <h3 class="mt-1 font-bold text-gray-900">{{ $k->judul }}</h3>

                            <div class="mt-4 h-2 w-full rounded-full bg-sky-100">
                                <div class="h-2 rounded-full {{ $nonaktif ? 'bg-gray-400' : 'bg-sky-500' }}" style="width: {{ $persen }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-gray-500">
                                Terkumpul Rp {{ number_format($k->terkumpul, 0, ',', '.') }}
                                dari Rp {{ number_format($k->target_dana, 0, ',', '.') }}
                            </p>

                            @if ($status === 'aktif')
                                <a href="{{ route('donatur.donasi.create', $k) }}" class="mt-4 block rounded-lg bg-sky-500 py-2 text-center text-sm font-semibold text-white hover:bg-sky-600 transition">Donasi Sekarang</a>
                            @elseif ($status === 'belum_dibuka')
                                <span class="mt-4 block rounded-lg bg-gray-200 py-2 text-center text-sm font-semibold text-gray-500">
                                    Dibuka {{ $k->tanggal_mulai->translatedFormat('d F Y') }}
                                </span>
                            @else
                                <span class="mt-4 block rounded-lg bg-gray-200 py-2 text-center text-sm font-semibold text-gray-500">{{ $status === 'ditutup' ? 'Kampanye ditutup' : 'Kampanye selesai' }}</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Program Kerja Unggulan -->
    <section id="proker" class="bg-white border-y border-sky-100">
        <div class="max-w-6xl mx-auto px-4 py-16">
            <h2 class="text-2xl font-bold text-sky-900 text-center">Program Kerja Unggulan</h2>
            <p class="text-gray-600 mt-1 text-center">Tiga program utama Komunitas Senyum Anak Nusantara Chapter Kediri.</p>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Ekspedisi Merah Putih', 'Menyelenggarakan perlombaan 17 Agustusan bagi anak-anak di sekolah dasar terpencil.'],
                    ['Sekolah Nusantara', 'Kegiatan mengajar oleh relawan di sekolah dasar untuk mendukung pendidikan anak.'],
                    ['Seribu Senyum Nusantara', 'Kunjungan ke panti asuhan untuk berbagi kebahagiaan dan kepedulian bersama anak-anak.'],
                ] as $i => $p)
                    <div class="rounded-2xl bg-sky-50 p-6 border border-sky-100">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-sky-500 text-lg font-bold text-white">{{ $i + 1 }}</span>
                        <h3 class="mt-4 text-lg font-bold text-sky-900">{{ $p[0] }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $p[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-sky-900 text-sky-100">
        <div class="max-w-6xl mx-auto px-4 py-8 text-center text-sm">
            <p class="font-semibold">Komunitas Senyum Anak Nusantara Chapter Kediri</p>
            <p class="mt-1 text-sky-300">&copy; {{ date('Y') }} Seluruh hak dilindungi.</p>
        </div>
    </footer>
</body>
</html>