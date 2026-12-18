<x-dynamic-component :component="auth()->check() ? 'app-layout' : 'publik-layout'">
    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-sky-900">Tentang {{ $profil->nama_komunitas ?? 'Senyum Anak Nusantara' }}</h1>

            @if (! $profil)
                <p class="mt-4 text-gray-500">Profil komunitas belum diisi.</p>
            @else
                @if ($profil->tentang)
                    <p class="mt-4 whitespace-pre-line text-gray-700 leading-relaxed">{{ $profil->tentang }}</p>
                @endif

                <div class="mt-8 grid gap-6 md:grid-cols-2">
                    @if ($profil->visi)
                        <div class="rounded-xl bg-sky-50 p-5">
                            <h2 class="font-bold text-sky-900">Visi</h2>
                            <p class="mt-2 text-sm text-gray-700 whitespace-pre-line">{{ $profil->visi }}</p>
                        </div>
                    @endif
                    @if ($profil->misi)
                        <div class="rounded-xl bg-sky-50 p-5">
                            <h2 class="font-bold text-sky-900">Misi</h2>
                            <ul class="mt-2 list-disc ps-5 text-sm text-gray-700 space-y-1">
                                @foreach (preg_split('/\r\n|\r|\n/', trim($profil->misi)) as $m)
                                    @if (trim($m) !== '') <li>{{ $m }}</li> @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            <h2 class="mt-10 text-xl font-bold text-sky-900">Struktur Pengurus</h2>
            @if ($struktur->isEmpty())
                <p class="mt-3 text-sm text-gray-500">Struktur pengurus belum diisi.</p>
            @else
                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($struktur as $s)
                        <div class="rounded-xl bg-white p-5 text-center shadow-sm">
                            @if ($s->foto)
                                <img src="{{ asset('storage/'.$s->foto) }}" class="mx-auto h-20 w-20 rounded-full object-cover" alt="{{ $s->nama }}">
                            @else
                                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-sky-100 text-2xl font-bold text-sky-700">{{ strtoupper(substr($s->nama, 0, 1)) }}</div>
                            @endif
                            <p class="mt-3 font-semibold text-gray-900">{{ $s->nama }}</p>
                            <p class="text-xs text-sky-600">{{ $s->jabatan }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($profil && ($profil->alamat || $profil->email || $profil->no_hp || $profil->instagram))
                <h2 class="mt-10 text-xl font-bold text-sky-900">Kontak</h2>
                <ul class="mt-3 space-y-1 text-sm text-gray-700">
                    @if ($profil->alamat) <li>Alamat: {{ $profil->alamat }}</li> @endif
                    @if ($profil->email) <li>Email: {{ $profil->email }}</li> @endif
                    @if ($profil->no_hp) <li>Telepon/WhatsApp: {{ $profil->no_hp }}</li> @endif
                    @if ($profil->instagram) <li>Instagram: {{ $profil->instagram }}</li> @endif
                </ul>
            @endif
        </div>
    </div>
</x-dynamic-component>