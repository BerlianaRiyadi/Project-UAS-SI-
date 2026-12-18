@csrf
<div class="space-y-5">
    <div>
        <x-input-label for="proker_id" value="Program Kerja (Proker)" />
        <select id="proker_id" name="proker_id" required
            class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
            <option value="">-- Pilih proker --</option>
            @foreach ($proker as $p)
                <option value="{{ $p->proker_id }}" @selected(old('proker_id', $kampanye->proker_id) == $p->proker_id)>{{ $p->nama_proker }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('proker_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="judul" value="Judul Kampanye" />
        <x-text-input id="judul" name="judul" type="text" class="mt-1 block w-full" :value="old('judul', $kampanye->judul)" required />
        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="deskripsi" value="Deskripsi" />
        <textarea id="deskripsi" name="deskripsi" rows="4" required
            class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">{{ old('deskripsi', $kampanye->deskripsi) }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="gambar" value="Gambar Kampanye (JPG/PNG, maks. 2 MB)" />
        @if ($kampanye->gambar)
            <img src="{{ asset('storage/'.$kampanye->gambar) }}" alt="Gambar saat ini" class="mt-2 mb-2 h-32 rounded-lg object-cover">
            <p class="text-xs text-gray-500 mb-1">Kosongkan jika tidak ingin mengganti gambar.</p>
        @endif
        <input id="gambar" name="gambar" type="file" accept="image/png,image/jpeg"
            class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-sky-100 file:px-4 file:py-2 file:font-semibold file:text-sky-700 hover:file:bg-sky-200">
        <x-input-error :messages="$errors->get('gambar')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="target_dana" value="Target Dana (Rp)" />
        <x-text-input id="target_dana" name="target_dana" type="number" min="1" class="mt-1 block w-full" :value="old('target_dana', $kampanye->target_dana)" required />
        <x-input-error :messages="$errors->get('target_dana')" class="mt-2" />
    </div>

        <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <x-input-label for="tanggal_mulai" value="Tanggal Mulai Donasi" />
            <x-text-input id="tanggal_mulai" name="tanggal_mulai" type="date" class="mt-1 block w-full" :value="old('tanggal_mulai', $kampanye->tanggal_mulai?->format('Y-m-d'))" required />
            <x-input-error :messages="$errors->get('tanggal_mulai')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="tanggal_selesai" value="Tanggal Selesai Donasi" />
            <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="mt-1 block w-full" :value="old('tanggal_selesai', $kampanye->tanggal_selesai?->format('Y-m-d'))" required />
            <x-input-error :messages="$errors->get('tanggal_selesai')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="status" value="Status Kampanye" />
        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
            @foreach (['draf' => 'Draf (belum dipublikasikan)', 'aktif' => 'Aktif (mengikuti tanggal)', 'ditutup' => 'Ditutup (donasi dihentikan)'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('status', $kampanye->status ?? 'draf') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-600 transition">Simpan</button>
    <a href="{{ route('pengurus.kampanye.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
</div>