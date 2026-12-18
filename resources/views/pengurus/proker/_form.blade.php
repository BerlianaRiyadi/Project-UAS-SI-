@csrf
<div class="space-y-5">
    <div>
        <x-input-label for="nama_proker" value="Nama Proker" />
        <x-text-input id="nama_proker" name="nama_proker" type="text" class="mt-1 block w-full" :value="old('nama_proker', $proker->nama_proker)" required autofocus />
        <x-input-error :messages="$errors->get('nama_proker')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="deskripsi" value="Deskripsi" />
        <textarea id="deskripsi" name="deskripsi" rows="4" required
            class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">{{ old('deskripsi', $proker->deskripsi) }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="lokasi" value="Lokasi" />
        <x-text-input id="lokasi" name="lokasi" type="text" class="mt-1 block w-full" :value="old('lokasi', $proker->lokasi)" required />
        <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <x-input-label for="tanggal_mulai" value="Tanggal Mulai" />
            <x-text-input id="tanggal_mulai" name="tanggal_mulai" type="date" class="mt-1 block w-full" :value="old('tanggal_mulai', $proker->tanggal_mulai)" required />
            <x-input-error :messages="$errors->get('tanggal_mulai')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="tanggal_selesai" value="Tanggal Selesai" />
            <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="mt-1 block w-full" :value="old('tanggal_selesai', $proker->tanggal_selesai)" required />
            <x-input-error :messages="$errors->get('tanggal_selesai')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
            @foreach (['rencana' => 'Rencana', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('status', $proker->status ?? 'rencana') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-600 transition">Simpan</button>
    <a href="{{ route('pengurus.proker.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
</div>