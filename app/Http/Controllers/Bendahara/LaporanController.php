<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LaporanController extends Controller
{
    private function aturan(): array
    {
        return [
            'jenis'   => ['required', 'in:kegiatan,keuangan,tahunan'],
            'judul'   => ['required', 'string', 'max:150'],
            'periode' => ['nullable', 'string', 'max:50'],
            'isi'     => ['nullable', 'string'],
            'file'    => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'status'  => ['required', 'in:draf,dipublikasikan'],
        ];
    }

    // Laporan harus punya ringkasan teks atau file PDF
    private function cekIsi(Request $request, ?Laporan $laporan = null): void
    {
        $adaFile = $request->hasFile('file') || ($laporan && $laporan->file);

        if (! $request->filled('isi') && ! $adaFile) {
            throw ValidationException::withMessages([
                'isi' => 'Isi ringkasan laporan atau unggah file PDF.',
            ]);
        }
    }

    public function index(Request $request)
    {
        $laporan = Laporan::with('user')
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis', $request->jenis))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('laporan_id')
            ->paginate(10)->withQueryString();

        return view('bendahara.laporan.index', compact('laporan'));
    }

    public function create()
    {
        return view('bendahara.laporan.create', ['laporan' => new Laporan]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $this->cekIsi($request);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('laporan', 'public');
        } else {
            unset($data['file']);
        }

        Laporan::create($data + ['user_id' => Auth::id()]);

        return redirect()->route('bendahara.laporan.index')->with('success', 'Laporan berhasil disimpan.');
    }

    public function edit(Laporan $laporan)
    {
        return view('bendahara.laporan.edit', compact('laporan'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $data = $request->validate($this->aturan());
        $this->cekIsi($request, $laporan);

        if ($request->hasFile('file')) {
            if ($laporan->file) {
                Storage::disk('public')->delete($laporan->file);
            }
            $data['file'] = $request->file('file')->store('laporan', 'public');
        } else {
            unset($data['file']);
        }

        $laporan->update($data);

        return redirect()->route('bendahara.laporan.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        if ($laporan->file) {
            Storage::disk('public')->delete($laporan->file);
        }

        $laporan->delete();

        return redirect()->route('bendahara.laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }
}