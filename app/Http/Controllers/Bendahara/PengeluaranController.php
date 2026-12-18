<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Kampanye;
use App\Models\Pengeluaran;
use App\Models\Proker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PengeluaranController extends Controller
{
    private function aturan(): array
    {
        return [
            'kampanye_id' => ['required', 'exists:kampanye,kampanye_id'],
            'tanggal'     => ['required', 'date', 'before_or_equal:today'],
            'keterangan'  => ['required', 'string', 'max:255'],
            'nominal'     => ['required', 'integer', 'min:1'],
            'bukti'       => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    private function cekDana(int $kampanyeId, int $nominal, int $nominalLama = 0): void
    {
        $kampanye = Kampanye::findOrFail($kampanyeId);
        $tersedia = $kampanye->dana_tersedia + $nominalLama;

        if ($nominal > $tersedia) {
            throw ValidationException::withMessages([
                'nominal' => 'Nominal melebihi dana tersedia kampanye "'.$kampanye->judul.'" (Rp '.number_format(max($tersedia, 0), 0, ',', '.').').',
            ]);
        }
    }

    public function index(Request $request)
    {
        $filter = fn ($q) => $q->when($request->filled('kampanye_id'), fn ($q) => $q->where('kampanye_id', $request->kampanye_id));

        $pengeluaran = Pengeluaran::with('kampanye.proker', 'user')
            ->tap($filter)
            ->latest('tanggal')->latest('pengeluaran_id')
            ->paginate(10)->withQueryString();

        $totalTampil = Pengeluaran::tap($filter)->sum('nominal');
        $proker      = Proker::orderBy('nama_proker')->get();
        $kampanye    = Kampanye::orderBy('judul')->get();

        return view('bendahara.pengeluaran.index', compact('pengeluaran', 'totalTampil', 'proker', 'kampanye'));
    }

    public function create()
    {
        return view('bendahara.pengeluaran.create', [
            'pengeluaran' => new Pengeluaran,
            'kampanye'    => Kampanye::with('proker')->orderBy('judul')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $this->cekDana((int) $data['kampanye_id'], (int) $data['nominal']);

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')->store('bukti', 'public');
        } else {
            unset($data['bukti']);
        }

        Pengeluaran::create($data + ['user_id' => Auth::id()]);

        return redirect()->route('bendahara.pengeluaran.index')->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('bendahara.pengeluaran.edit', [
            'pengeluaran' => $pengeluaran,
            'kampanye'    => Kampanye::with('proker')->orderBy('judul')->get(),
        ]);
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $data = $request->validate($this->aturan());

        // Nominal lama dikembalikan dulu hanya jika proker-nya sama
        $prokerBaru  = Kampanye::findOrFail($data['kampanye_id'])->proker_id;
        $prokerLama  = $pengeluaran->kampanye->proker_id;
        $nominalLama = (int) $pengeluaran->kampanye_id === (int) $data['kampanye_id'] ? (int) $pengeluaran->nominal : 0;

        $this->cekDana((int) $data['kampanye_id'], (int) $data['nominal'], $nominalLama);

        if ($request->hasFile('bukti')) {
            if ($pengeluaran->bukti) {
                Storage::disk('public')->delete($pengeluaran->bukti);
            }
            $data['bukti'] = $request->file('bukti')->store('bukti', 'public');
        } else {
            unset($data['bukti']);
        }

        $pengeluaran->update($data);

        return redirect()->route('bendahara.pengeluaran.index')->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        if ($pengeluaran->bukti) {
            Storage::disk('public')->delete($pengeluaran->bukti);
        }

        $pengeluaran->delete();

        return redirect()->route('bendahara.pengeluaran.index')->with('success', 'Pengeluaran berhasil dihapus.');
    }
}