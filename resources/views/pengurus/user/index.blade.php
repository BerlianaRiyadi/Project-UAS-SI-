<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola User</h2>
            <a href="{{ route('pengurus.user.create') }}" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600 transition">+ Tambah User</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
            @endif

            <form method="GET" action="{{ route('pengurus.user.index') }}" class="mb-4 flex flex-wrap items-center gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email"
                    class="rounded-lg border-gray-300 text-sm focus:border-sky-400 focus:ring-sky-400">
                <select name="role" class="rounded-lg border-gray-300 text-sm focus:border-sky-400 focus:ring-sky-400">
                    <option value="">Semua peran</option>
                    @foreach (['donatur', 'pengurus', 'bendahara'] as $r)
                        <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600">Terapkan</button>
                <a href="{{ route('pengurus.user.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
            </form>

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-50 text-left text-sky-900">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Nomor HP</th>
                            <th class="px-4 py-3">Peran</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($user as $u)
                            <tr>
                                <td class="px-4 py-3">{{ $user->firstItem() + $loop->index }}</td>
                                <td class="px-4 py-3 font-medium">
                                    {{ $u->nama }}
                                    @if ($u->user_id === Auth::id())
                                        <span class="ms-1 rounded bg-sky-100 px-2 py-0.5 text-[10px] font-semibold text-sky-700">Anda</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $u->email }}</td>
                                <td class="px-4 py-3">{{ $u->no_hp ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $u->role === 'pengurus' ? 'bg-purple-100 text-purple-700' : ($u->role === 'bendahara' ? 'bg-green-100 text-green-700' : 'bg-sky-100 text-sky-700') }}">
                                        {{ ucfirst($u->role) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('pengurus.user.edit', $u) }}" class="rounded-md bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-200">Ubah</a>
                                        <form method="POST" action="{{ route('pengurus.user.destroy', $u) }}" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada user.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $user->links() }}</div>
        </div>
    </div>
</x-app-layout>