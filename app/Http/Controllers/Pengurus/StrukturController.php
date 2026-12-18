<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\Struktur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StrukturController extends Controller
{
    public function index()
    {
        $struktur = Struktur::orderBy('urutan')->orderBy('struktur_id')->get();

        return view('pengurus.struktur.index', compact('struktur'));
    }

    public function create()
    {
        return view('pengurus.struktur.form', ['item' => new Struktur(['urutan' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('struktur', 'public');
        }

        Struktur::create($data);

        return redirect()->route('pengurus.struktur.index')->with('success', 'Anggota struktur berhasil ditambahkan.');
    }

    public function edit(Struktur $struktur)
    {
        return view('pengurus.struktur.form', ['item' => $struktur]);
    }

    public function update(Request $request, Struktur $struktur)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            if ($struktur->foto) {
                Storage::disk('public')->delete($struktur->foto);
            }
            $data['foto'] = $request->file('foto')->store('struktur', 'public');
        }

        $struktur->update($data);

        return redirect()->route('pengurus.struktur.index')->with('success', 'Struktur berhasil diperbarui.');
    }

    public function destroy(Struktur $struktur)
    {
        if ($struktur->foto) {
            Storage::disk('public')->delete($struktur->foto);
        }
        $struktur->delete();

        return redirect()->route('pengurus.struktur.index')->with('success', 'Anggota struktur berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:100'],
            'urutan'  => ['required', 'integer', 'min:0'],
            'foto'    => ['nullable', 'image', 'max:2048'],
        ]);
    }
}