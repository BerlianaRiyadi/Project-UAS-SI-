<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit()
    {
        $profil = Profil::first() ?? new Profil(['nama_komunitas' => 'Senyum Anak Nusantara Chapter Kediri']);

        return view('pengurus.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_komunitas' => ['required', 'string', 'max:100'],
            'tentang'        => ['nullable', 'string'],
            'visi'           => ['nullable', 'string'],
            'misi'           => ['nullable', 'string'],
            'alamat'         => ['nullable', 'string', 'max:255'],
            'email'          => ['nullable', 'email', 'max:100'],
            'no_hp'          => ['nullable', 'string', 'max:20'],
            'instagram'      => ['nullable', 'string', 'max:100'],
        ]);

        $profil = Profil::first() ?? new Profil;
        $profil->fill($data)->save();

        return back()->with('success', 'Profil komunitas berhasil disimpan.');
    }
}