<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $item->exists ? 'Ubah' : 'Tambah' }} Dokumentasi</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" enctype="multipart/form-data"
                    action="{{ $item->exists ? route('pengurus.dokumentasi.update', $item) : route('pengurus.dokumentasi.store') }}" class="space-y-5">
                    @csrf
                    @if ($item->exists) @method('PUT') @endif

                    <div>
                        <x-input-label for="judul" value="Judul" />
                        <x-text-input id="judul" name="judul" class="mt-1 block w-full" :value="old('judul', $item->judul)" required />
                        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="proker_id" value="Program Kerja (opsional)" />
                        <select id="proker_id" name="proker_id" class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
                            <option value="">Umum</option>
                            @foreach ($proker as $p)
                                <option value="{{ $p->proker_id }}" @selected((int) old('proker_id', $item->proker_id) === $p->proker_id)>{{ $p->nama_proker }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="tanggal" value="Tanggal Kegiatan" />
                        <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="old('tanggal', optional($item->tanggal)->format('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="deskripsi" value="Deskripsi" />
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="foto" value="Foto{{ $item->exists ? ' (kosongkan jika tidak diganti)' : '' }} (maks. 4 MB)" />
                        @if ($item->foto)
                            <img src="{{ asset('storage/'.$item->foto) }}" class="mt-2 h-28 rounded-lg object-cover" alt="">
                        @endif
                        <input id="foto" name="foto" type="file" accept="image/*" class="mt-2 block w-full text-sm">
                        <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-600 transition">Simpan</button>
                        <a href="{{ route('pengurus.dokumentasi.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>