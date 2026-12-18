@csrf
<div class="space-y-5">
    <div>
        <x-input-label for="nama" value="Nama" />
        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $user->nama)" required />
        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="no_hp" value="Nomor HP" />
        <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full" :value="old('no_hp', $user->no_hp)" />
        <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="role" value="Peran" />
        <select id="role" name="role" class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
            @foreach (['donatur' => 'Donatur', 'pengurus' => 'Pengurus Komunitas', 'bendahara' => 'Bendahara'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('role', $user->role ?? 'donatur') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password" value="Password{{ $user->exists ? ' (kosongkan jika tidak diubah)' : '' }}" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" :required="! $user->exists" autocomplete="new-password" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password_confirmation" value="Konfirmasi Password" />
        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-600 transition">Simpan</button>
    <a href="{{ route('pengurus.user.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
</div>