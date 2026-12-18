<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Status Donasi</h2>
    </x-slot>

    @php $status = $donasi->pembayaran->status; @endphp

    <div class="py-10">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-lg text-center">

                @if ($status === 'berhasil')
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-3xl text-green-600">&#10003;</div>
                    <h3 class="mt-4 text-xl font-bold text-gray-900">Terima kasih atas donasi Anda!</h3>
                    <p class="mt-2 text-sm text-gray-600">Donasi Anda telah kami terima dan akan membantu program Senyum Anak Nusantara.</p>
                @elseif ($status === 'pending')
                    <h3 class="text-xl font-bold text-gray-900">Menunggu Pembayaran</h3>
                    <p class="mt-2 text-sm text-gray-600">Pembayaran belum selesai. Anda dapat melanjutkan pembayaran atau memeriksa status kembali.</p>
                    <a href="{{ route('donatur.donasi.bayar', $donasi) }}" class="mt-5 inline-block rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-sky-600">Lanjutkan Pembayaran</a>
                @else
                    <h3 class="text-xl font-bold text-gray-900">Pembayaran {{ $status === 'kedaluwarsa' ? 'Kedaluwarsa' : 'Gagal' }}</h3>
                    <p class="mt-2 text-sm text-gray-600">Donasi belum berhasil diproses. Silakan coba kembali.</p>
                    <a href="{{ route('donatur.donasi.create', $donasi->kampanye) }}" class="mt-5 inline-block rounded-lg bg-sky-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-sky-600">Coba Lagi</a>
                @endif

                <dl class="mt-8 divide-y divide-gray-100 text-left text-sm">
                    <div class="flex justify-between py-2"><dt class="text-gray-500">Kampanye</dt><dd class="font-medium text-gray-900">{{ $donasi->kampanye->judul }}</dd></div>
                    <div class="flex justify-between py-2"><dt class="text-gray-500">Nominal</dt><dd class="font-medium text-gray-900">Rp {{ number_format($donasi->nominal, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between py-2"><dt class="text-gray-500">Metode</dt><dd class="font-medium text-gray-900">{{ $donasi->pembayaran->metode ?? '-' }}</dd></div>
                    <div class="flex justify-between py-2"><dt class="text-gray-500">No. pesanan</dt><dd class="font-medium text-gray-900">{{ $donasi->pembayaran->order_id }}</dd></div>
                    <div class="flex justify-between py-2"><dt class="text-gray-500">Status</dt><dd class="font-semibold text-gray-900">{{ ucfirst($status) }}</dd></div>
                </dl>

                <a href="{{ route('home') }}" class="mt-6 inline-block text-sm text-sky-600 underline">Kembali ke beranda</a>
            </div>
        </div>
    </div>
</x-app-layout>