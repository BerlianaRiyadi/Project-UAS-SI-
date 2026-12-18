<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Profil Komunitas</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('pengurus.profil.update') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    @php $cls = 'mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm'; @endphp

                    <div>
                        <x-input-label for="nama_komunitas" value="Nama Komunitas" />
                        <x-text-input id="nama_komunitas" name="nama_komunitas" class="mt-1 block w-full" :value="old('nama_komunitas', $profil->nama_komunitas)" required />
                        <x-input-error :messages="$errors->get('nama_komunitas')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="tentang" value="Tentang Komunitas" />
                        <textarea id="tentang" name="tentang" rows="4" class="{{ $cls }}">{{ old('tentang', $profil->tentang) }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="visi" value="Visi" />
                        <textarea id="visi" name="visi" rows="3" class="{{ $cls }}">{{ old('visi', $profil->visi) }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="misi" value="Misi (satu poin per baris)" />
                        <textarea id="misi" name="misi" rows="5" class="{{ $cls }}">{{ old('misi', $profil->misi) }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="alamat" value="Alamat" />
                        <x-text-input id="alamat" name="alamat" class="mt-1 block w-full" :value="old('alamat', $profil->alamat)" />
                    </div>
                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $profil->email)" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="no_hp" value="Nomor HP" />
                            <x-text-input id="no_hp" name="no_hp" class="mt-1 block w-full" :value="old('no_hp', $profil->no_hp)" />
                        </div>
                        <div>
                            <x-input-label for="instagram" value="Instagram" />
                            <x-text-input id="instagram" name="instagram" class="mt-1 block w-full" :value="old('instagram', $profil->instagram)" placeholder="@akun" />
                        </div>
                    </div>

                    <button type="submit" class="rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-600 transition">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>