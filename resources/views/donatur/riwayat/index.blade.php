<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Donasi</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kampanye</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($donasi as $d)
                            @php $status = $d->pembayaran->status ?? 'pending'; @endphp
                            <tr>
                                <td class="px-4 py-3">{{ $donasi->firstItem() + $loop->index }}</td>
                                <td class="px-4 py-3">{{ $d->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 font-medium">
                                    {{ $d->kampanye->judul ?? '-' }}
                                    @if ($d->is_anonim)
                                        <span class="ms-1 rounded bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-500">Anonim</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">Rp {{ number_format($d->nominal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $d->pembayaran->metode ?? '-' }}</td>
                                <td class="px-4 py-3"><x-status-bayar :status="$status" /></td>
                                <td class="px-4 py-3">
                                    @if ($status === 'pending')
                                        <a href="{{ route('donatur.donasi.bayar', $d) }}" class="rounded-md bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-200">Lanjutkan bayar</a>
                                    @else
                                        <a href="{{ route('donatur.donasi.selesai', $d) }}" class="rounded-md bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-200">Detail</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Anda belum pernah berdonasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $donasi->links() }}</div>
        </div>
    </div>
</x-app-layout>