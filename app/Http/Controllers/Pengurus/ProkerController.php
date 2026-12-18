<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\Proker;
use Illuminate\Http\Request;

class ProkerController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_proker'     => ['required', 'string', 'max:100'],
            'deskripsi'       => ['required', 'string'],
            'lokasi'          => ['required', 'string', 'max:100'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status'          => ['required', 'in:rencana,berjalan,selesai'],
        ];
    }

    public function index()
    {
        $proker = Proker::orderByDesc('tanggal_mulai')->paginate(10);
        return view('pengurus.proker.index', compact('proker'));
    }

    public function create()
    {
        return view('pengurus.proker.create', ['proker' => new Proker]);
    }

    public function store(Request $request)
    {
        Proker::create($request->validate($this->aturan()));
        return redirect()->route('pengurus.proker.index')->with('success', 'Proker berhasil ditambahkan.');
    }

    public function edit(Proker $proker)
    {
        return view('pengurus.proker.edit', compact('proker'));
    }

    public function update(Request $request, Proker $proker)
    {
        $proker->update($request->validate($this->aturan()));
        return redirect()->route('pengurus.proker.index')->with('success', 'Proker berhasil diperbarui.');
    }

    public function destroy(Proker $proker)
    {
        if ($proker->kampanye()->exists()) {
            return back()->with('error', 'Proker tidak dapat dihapus karena sudah memiliki kampanye sosial.');
        }

        $proker->delete();
        return redirect()->route('pengurus.proker.index')->with('success', 'Proker berhasil dihapus.');
    }
}