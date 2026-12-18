<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Kampanye Sosial</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('pengurus.kampanye.store') }}" enctype="multipart/form-data">
                    @include('pengurus.kampanye._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>