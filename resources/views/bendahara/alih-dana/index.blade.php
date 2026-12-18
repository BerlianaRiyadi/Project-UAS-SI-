<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Alihkan Sisa Dana</h2>
    </x-slot>

    @php
        $labelStatus = ['draf' => 'Draf', 'belum_dibuka' => 'Belum dibuka', 'aktif' => 'Aktif'];
    @endphp

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <!-- Form -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold text-sky-900">Alihkan Dana ke Kampanye Selanjutnya</h3>
                <p class="mt-1 text-sm text-gray-600">Sisa dana kampanye yang sudah selesai atau ditutup dapat dialihkan menjadi dana kampanye lain yang belum selesai.</p>

                @if ($kampanyeAsal->isEmpty() || $kampanyeTujuan->isEmpty())
                    <div class="mt-4 rounded-lg border border-dashed border-sky-300 bg-sky-50 p-6 text-sm text-gray-600">
                        @if ($kampanyeAsal->isEmpty())
                            Belum ada kampanye berstatus <strong>Selesai</strong> atau <strong>Ditutup</strong> yang memiliki sisa dana.
                        @endif
                        @if ($kampanyeTujuan->isEmpty())
                            Belum ada kampanye tujuan (kampanye yang belum selesai).
                        @endif
                    </div>
                @else
                    <form method="POST" action="{{ route('bendahara.alih-dana.store') }}" class="mt-5"
                          x-data='{ dana: @json($danaAsal), asal: "{{ old('kampanye_asal_id') }}" }'>
                        @csrf
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <x-input-label for="kampanye_asal_id" value="Kampanye Asal (selesai/ditutup)" />
                                <select id="kampanye_asal_id" name="kampanye_asal_id" x-model="asal" required
                                    class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
                                    <option value="">-- Pilih kampanye asal --</option>
                                    @foreach ($kampanyeAsal as $k)
                                        <option value="{{ $k->kampanye_id }}">{{ $k->judul }} ({{ $k->proker->nama_proker ?? '-' }})</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-sm text-gray-600" x-show="asal" style="display:none">
                                    Dana tersedia: <strong>Rp <span x-text="new Intl.NumberFormat('id-ID').format(dana[asal] ?? 0)"></span></strong>
                                </p>
                                <x-input-error :messages="$errors->get('kampanye_asal_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="kampanye_tujuan_id" value="Kampanye Tujuan" />
                                <select id="kampanye_tujuan_id" name="kampanye_tujuan_id" required
                                    class="mt-1 block w-full border-gray-300 focus:border-sky-400 focus:ring-sky-400 rounded-lg shadow-sm">
                                    <option value="">-- Pilih kampanye tujuan --</option>
                                    @foreach ($kampanyeTujuan as $k)
                                        <option value="{{ $k->kampanye_id }}" @selected(old('kampanye_tujuan_id') == $k->kampanye_id)>
                                            {{ $k->judul }} ({{ $k->proker->nama_proker ?? '-' }}, {{ $labelStatus[$k->status_kampanye] ?? $k->status_kampanye }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('kampanye_tujuan_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="nominal" value="Nominal yang Dialihkan (Rp)" />
                                <x-text-input id="nominal" name="nominal" type="number" min="1" class="mt-1 block w-full" :value="old('nominal')" required />
                                <x-input-error :messages="$errors->get('nominal')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tanggal" value="Tanggal" />
                                <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="old('tanggal', now()->format('Y-m-d'))" required />
                                <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                            </div>

                            <div class="md:col-span-2">
                                <x-input-label for="keterangan" value="Keterangan (opsional)" />
                                <x-text-input id="keterangan" name="keterangan" type="text" class="mt-1 block w-full" :value="old('keterangan')" />
                                <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                            </div>
                        </div>

                        <button type="submit" onclick="return confirm('Alihkan dana? Catatan alih dana tidak dapat diubah atau dihapus.')"
                            class="mt-6 rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-600 transition">
                            Alihkan Dana
                        </button>
                    </form>
                @endif
            </div>

            <!-- Riwayat -->
            <h3 class="mt-10 mb-2 font-semibold text-sky-900">Riwayat Alih Dana</h3>
            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kampanye Asal</th>
                            <th class="px-4 py-3">Kampanye Tujuan</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3">Dicatat oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($riwayat as $r)
                            <tr>
                                <td class="px-4 py-3">{{ $riwayat->firstItem() + $loop->index }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $r->tanggal->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    {{ $r->kampanyeAsal->judul ?? '-' }}
                                    <p class="text-xs text-gray-500">{{ $r->kampanyeAsal->proker->nama_proker ?? '' }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    {{ $r->kampanyeTujuan->judul ?? '-' }}
                                    <p class="text-xs text-gray-500">{{ $r->kampanyeTujuan->proker->nama_proker ?? '' }}</p>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($r->nominal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $r->keterangan ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $r->user->nama ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada riwayat alih dana.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $riwayat->links() }}</div>
        </div>
    </div>
</x-app-layout>