@csrf
<div class="space-y-5">
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <x-input-label for="jenis" value="Jenis Laporan" />
            <select id="jenis" name="jenis" required
                class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
                @foreach (['kegiatan' => 'Laporan Kegiatan', 'keuangan' => 'Laporan Keuangan', 'tahunan' => 'Laporan Tahunan'] as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(old('jenis', $laporan->jenis) === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="periode" value="Periode (opsional, contoh: 2026/2027)" />
            <x-text-input id="periode" name="periode" type="text" class="mt-1 block w-full" :value="old('periode', $laporan->periode)" />
            <x-input-error :messages="$errors->get('periode')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="judul" value="Judul Laporan" />
        <x-text-input id="judul" name="judul" type="text" class="mt-1 block w-full" :value="old('judul', $laporan->judul)" required />
        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="isi" value="Ringkasan Laporan" />
        <textarea id="isi" name="isi" rows="6"
            class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">{{ old('isi', $laporan->isi) }}</textarea>
        <p class="mt-1 text-xs text-gray-500">Isi ringkasan dan/atau unggah file PDF. Salah satunya wajib diisi.</p>
        <x-input-error :messages="$errors->get('isi')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="file" value="File Laporan (PDF, maks. 5 MB)" />
        @if ($laporan->file)
            <p class="mt-1 text-xs text-gray-500">
                File saat ini: <a href="{{ asset('storage/'.$laporan->file) }}" target="_blank" class="text-sky-600 underline">lihat</a>.
                Kosongkan jika tidak ingin mengganti.
            </p>
        @endif
        <input id="file" name="file" type="file" accept="application/pdf"
            class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-sky-100 file:px-4 file:py-2 file:font-semibold file:text-sky-700 hover:file:bg-sky-200">
        <x-input-error :messages="$errors->get('file')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
            @foreach (['draf' => 'Draf (belum tampil di publik)', 'dipublikasikan' => 'Dipublikasikan (tampil untuk publik dan donatur)'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('status', $laporan->status ?? 'draf') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div class="rounded-lg bg-yellow-50 px-4 py-3 text-xs text-yellow-800">
        Laporan yang dipublikasikan dapat dibaca publik. Jangan mencantumkan data pribadi donatur (email, nomor HP) di dalamnya.
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-600 transition">Simpan</button>
    <a href="{{ route('bendahara.laporan.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
</div>