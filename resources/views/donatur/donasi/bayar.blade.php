<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pembayaran Donasi</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-4 rounded-lg bg-yellow-100 px-4 py-3 text-sm text-yellow-800">
                <strong>Mode simulasi.</strong> Pembayaran belum terhubung ke payment gateway. Pilih hasil pembayaran untuk menguji alur donasi.
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <div class="text-center">
                    <p class="text-sm text-gray-500">Kampanye</p>
                    <p class="font-bold text-gray-900">{{ $donasi->kampanye->judul }}</p>

                    <p class="mt-4 text-sm text-gray-500">Nominal donasi</p>
                    <p class="text-3xl font-extrabold text-sky-700">Rp {{ number_format($donasi->nominal, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-gray-400">No. pesanan: {{ $donasi->pembayaran->order_id }}</p>
                </div>

                <form method="POST" action="{{ route('donatur.donasi.proses', $donasi) }}" class="mt-6">
                    @csrf

                    <p class="mb-2 text-sm font-medium text-gray-700">Metode pembayaran</p>
                    <div class="space-y-2">
                        @foreach (['QRIS', 'Transfer Bank', 'E-Wallet'] as $i => $m)
                            <label class="flex items-center rounded-lg border border-gray-200 px-4 py-3 text-sm hover:bg-sky-50">
                                <input type="radio" name="metode" value="{{ $m }}" @checked($i === 0)
                                    class="border-gray-300 text-sky-500 focus:ring-sky-400">
                                <span class="ms-3">{{ $m }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-6 space-y-2">
                        <button type="submit" name="hasil" value="berhasil"
                            class="w-full rounded-lg bg-sky-500 px-4 py-3 text-sm font-semibold uppercase tracking-widest text-white shadow hover:bg-sky-600 transition">
                            Simulasi: Bayar Berhasil
                        </button>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="submit" name="hasil" value="gagal"
                                class="rounded-lg bg-red-100 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-200">
                                Simulasi: Gagal
                            </button>
                            <button type="submit" name="hasil" value="kedaluwarsa"
                                class="rounded-lg bg-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-300">
                                Simulasi: Kedaluwarsa
                            </button>
                        </div>
                    </div>
                </form>

                <a href="{{ route('donatur.donasi.selesai', $donasi) }}" class="mt-4 block text-center text-sm text-sky-600 underline">Bayar nanti, lihat status</a>
            </div>
        </div>
    </div>
</x-app-layout>