<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use App\Models\Proker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumentasiController extends Controller
{
    public function index()
    {
        $dokumentasi = Dokumentasi::with('proker')->latest('tanggal')->paginate(9);

        return view('pengurus.dokumentasi.index', compact('dokumentasi'));
    }

    public function create()
    {
        return view('pengurus.dokumentasi.form', [
            'item'  => new Dokumentasi(['tanggal' => now()]),
            'proker' => Proker::orderBy('nama_proker')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $data['foto'] = $request->file('foto')->store('dokumentasi', 'public');

        Dokumentasi::create($data);

        return redirect()->route('pengurus.dokumentasi.index')->with('success', 'Dokumentasi berhasil ditambahkan.');
    }

    public function edit(Dokumentasi $dokumentasi)
    {
        return view('pengurus.dokumentasi.form', [
            'item'  => $dokumentasi,
            'proker' => Proker::orderBy('nama_proker')->get(),
        ]);
    }

    public function update(Request $request, Dokumentasi $dokumentasi)
    {
        $data = $this->validasi($request, false);

        if ($request->hasFile('foto')) {
            Storage::disk('public')->delete($dokumentasi->foto);
            $data['foto'] = $request->file('foto')->store('dokumentasi', 'public');
        }

        $dokumentasi->update($data);

        return redirect()->route('pengurus.dokumentasi.index')->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(Dokumentasi $dokumentasi)
    {
        Storage::disk('public')->delete($dokumentasi->foto);
        $dokumentasi->delete();

        return redirect()->route('pengurus.dokumentasi.index')->with('success', 'Dokumentasi berhasil dihapus.');
    }

    private function validasi(Request $request, bool $wajibFoto): array
    {
        return $request->validate([
            'proker_id' => ['nullable', 'exists:proker,proker_id'],
            'judul'     => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal'   => ['required', 'date'],
            'foto'      => [$wajibFoto ? 'required' : 'nullable', 'image', 'max:4096'],
        ]);
    }
}