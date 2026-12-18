<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Pengeluaran</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('bendahara.pengeluaran.update', $pengeluaran) }}" enctype="multipart/form-data">
                    @method('PUT')
                    @include('bendahara.pengeluaran._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>