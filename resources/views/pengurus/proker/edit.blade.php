<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Proker</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('pengurus.proker.update', $proker) }}">
                    @method('PUT')
                    @include('pengurus.proker._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>