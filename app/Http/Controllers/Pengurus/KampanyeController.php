<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\Kampanye;
use App\Models\Proker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KampanyeController extends Controller
{
    private function aturan(): array
    {
        return [
            'proker_id'       => ['required', 'exists:proker,proker_id'],
            'judul'           => ['required', 'string', 'max:100'],
            'deskripsi'       => ['required', 'string'],
            'gambar'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'target_dana'     => ['required', 'integer', 'min:1'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status'          => ['required', 'in:draf,aktif,ditutup'],
        ];
    }

    public function index()
    {
        $kampanye = Kampanye::with('proker')->orderByDesc('tanggal_mulai')->paginate(10);
        return view('pengurus.kampanye.index', compact('kampanye'));
    }

    public function create()
    {
        return view('pengurus.kampanye.create', [
            'kampanye' => new Kampanye,
            'proker'   => Proker::orderBy('nama_proker')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kampanye', 'public');
        } else {
            unset($data['gambar']);
        }

        Kampanye::create($data);

        return redirect()->route('pengurus.kampanye.index')->with('success', 'Kampanye berhasil ditambahkan.');
    }

    public function edit(Kampanye $kampanye)
    {
        return view('pengurus.kampanye.edit', [
            'kampanye' => $kampanye,
            'proker'   => Proker::orderBy('nama_proker')->get(),
        ]);
    }

    public function update(Request $request, Kampanye $kampanye)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('gambar')) {
            if ($kampanye->gambar) {
                Storage::disk('public')->delete($kampanye->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('kampanye', 'public');
        } else {
            unset($data['gambar']);
        }

        $kampanye->update($data);

        return redirect()->route('pengurus.kampanye.index')->with('success', 'Kampanye berhasil diperbarui.');
    }

    public function destroy(Kampanye $kampanye)
    {
        if ($kampanye->donasi()->exists()) {
            return back()->with('error', 'Kampanye tidak dapat dihapus karena sudah memiliki donasi.');
        }

        if ($kampanye->gambar) {
            Storage::disk('public')->delete($kampanye->gambar);
        }

        $kampanye->delete();

        return redirect()->route('pengurus.kampanye.index')->with('success', 'Kampanye berhasil dihapus.');
    }
}