@csrf
<div class="space-y-5">
        <div>
        <x-input-label for="kampanye_id" value="Kampanye Sosial" />
        <select id="kampanye_id" name="kampanye_id" required
            class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
            <option value="">-- Pilih kampanye --</option>
            @foreach ($kampanye as $k)
                <option value="{{ $k->kampanye_id }}" @selected(old('kampanye_id', $pengeluaran->kampanye_id) == $k->kampanye_id)>
                    {{ $k->judul }} ({{ $k->proker->nama_proker ?? '-' }}, dana tersedia Rp {{ number_format($k->dana_tersedia, 0, ',', '.') }})
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('kampanye_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tanggal" value="Tanggal Pengeluaran" />
        <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="old('tanggal', $pengeluaran->tanggal?->format('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="keterangan" value="Keterangan" />
        <x-text-input id="keterangan" name="keterangan" type="text" class="mt-1 block w-full" :value="old('keterangan', $pengeluaran->keterangan)" required />
        <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nominal" value="Nominal (Rp)" />
        <x-text-input id="nominal" name="nominal" type="number" min="1" class="mt-1 block w-full" :value="old('nominal', $pengeluaran->nominal)" required />
        <x-input-error :messages="$errors->get('nominal')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="bukti" value="Bukti Pengeluaran (JPG/PNG/PDF, maks. 2 MB)" />
        @if ($pengeluaran->bukti)
            <p class="mt-1 text-xs text-gray-500">
                Bukti saat ini:
                <a href="{{ asset('storage/'.$pengeluaran->bukti) }}" target="_blank" class="text-sky-600 underline">lihat</a>.
                Kosongkan jika tidak ingin mengganti.
            </p>
        @endif
        <input id="bukti" name="bukti" type="file" accept="image/png,image/jpeg,application/pdf"
            class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-sky-100 file:px-4 file:py-2 file:font-semibold file:text-sky-700 hover:file:bg-sky-200">
        <x-input-error :messages="$errors->get('bukti')" class="mt-2" />
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-600 transition">Simpan</button>
    <a href="{{ route('bendahara.pengeluaran.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
</div>