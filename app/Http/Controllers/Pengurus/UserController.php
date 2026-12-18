<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\AlihDana;
use App\Models\Donasi;
use App\Models\Laporan;
use App\Models\Pengeluaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $user = User::query()
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%'.$request->q.'%';
                $q->where(fn ($q) => $q->where('nama', 'like', $kata)->orWhere('email', 'like', $kata));
            })
            ->orderBy('nama')
            ->paginate(10)->withQueryString();

        return view('pengurus.user.index', compact('user'));
    }

    public function create()
    {
        return view('pengurus.user.create', ['user' => new User]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:100', Rule::unique(User::class)],
            'no_hp'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', 'in:donatur,pengurus,bendahara'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::create($data);

        return redirect()->route('pengurus.user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('pengurus.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:100', Rule::unique(User::class)->ignore($user->user_id, 'user_id')],
            'no_hp'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', 'in:donatur,pengurus,bendahara'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        // Mencegah pengurus mengunci dirinya sendiri
        if ((int) $user->user_id === (int) Auth::id() && $data['role'] !== $user->role) {
            throw ValidationException::withMessages(['role' => 'Peran akun Anda sendiri tidak dapat diubah.']);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('pengurus.user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ((int) $user->user_id === (int) Auth::id()) {
            return back()->with('error', 'Akun Anda sendiri tidak dapat dihapus.');
        }

        $punyaRiwayat = Donasi::where('user_id', $user->user_id)->exists()
            || Pengeluaran::where('user_id', $user->user_id)->exists()
            || AlihDana::where('user_id', $user->user_id)->exists()
            || Laporan::where('user_id', $user->user_id)->exists();

        if ($punyaRiwayat) {
            return back()->with('error', 'User tidak dapat dihapus karena memiliki riwayat donasi, pengeluaran, alih dana, atau laporan.');
        }

        $user->delete();

        return redirect()->route('pengurus.user.index')->with('success', 'User berhasil dihapus.');
    }
}