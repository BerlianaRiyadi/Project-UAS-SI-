<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $item->exists ? 'Ubah' : 'Tambah' }} Anggota Struktur</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" enctype="multipart/form-data"
                    action="{{ $item->exists ? route('pengurus.struktur.update', $item) : route('pengurus.struktur.store') }}" class="space-y-5">
                    @csrf
                    @if ($item->exists) @method('PUT') @endif

                    <div>
                        <x-input-label for="nama" value="Nama" />
                        <x-text-input id="nama" name="nama" class="mt-1 block w-full" :value="old('nama', $item->nama)" required />
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="jabatan" value="Jabatan" />
                        <x-text-input id="jabatan" name="jabatan" class="mt-1 block w-full" :value="old('jabatan', $item->jabatan)" required />
                        <x-input-error :messages="$errors->get('jabatan')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="urutan" value="Urutan tampil (angka kecil tampil lebih dulu)" />
                        <x-text-input id="urutan" name="urutan" type="number" min="0" class="mt-1 block w-full" :value="old('urutan', $item->urutan)" required />
                        <x-input-error :messages="$errors->get('urutan')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="foto" value="Foto (opsional, maks. 2 MB)" />
                        @if ($item->foto)
                            <img src="{{ asset('storage/'.$item->foto) }}" class="mt-2 h-20 w-20 rounded-full object-cover" alt="">
                        @endif
                        <input id="foto" name="foto" type="file" accept="image/*" class="mt-2 block w-full text-sm">
                        <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-600 transition">Simpan</button>
                        <a href="{{ route('pengurus.struktur.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>