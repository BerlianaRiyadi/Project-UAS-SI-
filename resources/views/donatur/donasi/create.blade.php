<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Form Donasi</h2>
    </x-slot>

    @php
        $target = max((int) $kampanye->target_dana, 1);
        $persen = min(100, round($kampanye->terkumpul / $target * 100));
    @endphp

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-6 md:grid-cols-5">

            <!-- Ringkasan kampanye -->
            <div class="md:col-span-2 self-start overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="h-40 bg-sky-100">
                    @if ($kampanye->gambar)
                        <img src="{{ asset('storage/'.$kampanye->gambar) }}" alt="" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-sm text-sky-400">Gambar kampanye</div>
                    @endif
                </div>
                <div class="p-5">
                    <p class="text-xs font-semibold text-sky-600">{{ $kampanye->proker->nama_proker ?? '' }}</p>
                    <h3 class="mt-1 font-bold text-gray-900">{{ $kampanye->judul }}</h3>
                    <p class="mt-2 text-sm text-gray-600">{{ $kampanye->deskripsi }}</p>
                    <div class="mt-4 h-2 w-full rounded-full bg-sky-100">
                        <div class="h-2 rounded-full bg-sky-500" style="width: {{ $persen }}%"></div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">
                        Terkumpul Rp {{ number_format($kampanye->terkumpul, 0, ',', '.') }}
                        dari Rp {{ number_format($kampanye->target_dana, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <!-- Form -->
            <div class="md:col-span-3 bg-white p-6 shadow-sm sm:rounded-lg">
                @if (session('error'))
                    <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('donatur.donasi.store', $kampanye) }}" x-data="{ nominal: '{{ old('nominal') }}' }">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <x-input-label for="nama_donatur" value="Nama" />
                            <x-text-input id="nama_donatur" name="nama_donatur" type="text" class="mt-1 block w-full" :value="old('nama_donatur', Auth::user()->nama)" required />
                            <x-input-error :messages="$errors->get('nama_donatur')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', Auth::user()->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="no_hp" value="Nomor HP" />
                            <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full" :value="old('no_hp', Auth::user()->no_hp)" />
                            <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="nominal" value="Nominal Donasi (Rp)" />
                            <x-text-input id="nominal" name="nominal" type="number" min="10000" step="1000" class="mt-1 block w-full" x-model="nominal" required />
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ([25000, 50000, 100000, 250000] as $n)
                                    <button type="button" @click="nominal = {{ $n }}"
                                        class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100">
                                        {{ number_format($n, 0, ',', '.') }}
                                    </button>
                                @endforeach
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Minimal Rp 10.000.</p>
                            <x-input-error :messages="$errors->get('nominal')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="pesan" value="Pesan (opsional)" />
                            <textarea id="pesan" name="pesan" rows="3"
                                class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">{{ old('pesan') }}</textarea>
                            <x-input-error :messages="$errors->get('pesan')" class="mt-2" />
                        </div>

                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_anonim" value="1" @checked(old('is_anonim'))
                                class="rounded border-gray-300 text-sky-500 shadow-sm focus:ring-sky-400">
                            <span class="ms-2 text-sm text-gray-600">Donasi sebagai anonim</span>
                        </label>
                    </div>

                    <button type="submit" class="mt-6 w-full rounded-lg bg-sky-500 px-4 py-3 text-sm font-semibold uppercase tracking-widest text-white shadow hover:bg-sky-600 transition">
                        Lanjutkan ke Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>