<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\AlihDana;
use App\Models\Kampanye;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AlihDanaController extends Controller
{
    private const SELESAI = ['selesai', 'ditutup'];

    public function index()
    {
        $semua = Kampanye::with('proker')->orderBy('judul')->get();

        // Asal: kampanye selesai/ditutup yang masih punya sisa dana
        $kampanyeAsal = $semua
            ->filter(fn ($k) => in_array($k->status_kampanye, self::SELESAI) && $k->dana_tersedia > 0)
            ->values();

        // Tujuan: kampanye yang belum selesai/ditutup
        $kampanyeTujuan = $semua
            ->filter(fn ($k) => ! in_array($k->status_kampanye, self::SELESAI))
            ->values();

        $danaAsal = $kampanyeAsal->mapWithKeys(fn ($k) => [$k->kampanye_id => $k->dana_tersedia]);

        $riwayat = AlihDana::with('kampanyeAsal.proker', 'kampanyeTujuan.proker', 'user')
            ->latest('tanggal')->latest('alih_dana_id')
            ->paginate(10);

        return view('bendahara.alih-dana.index', compact('kampanyeAsal', 'kampanyeTujuan', 'danaAsal', 'riwayat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kampanye_asal_id'   => ['required', 'exists:kampanye,kampanye_id'],
            'kampanye_tujuan_id' => ['required', 'exists:kampanye,kampanye_id', 'different:kampanye_asal_id'],
            'nominal'            => ['required', 'integer', 'min:1'],
            'tanggal'            => ['required', 'date', 'before_or_equal:today'],
            'keterangan'         => ['nullable', 'string', 'max:255'],
        ]);

        $asal   = Kampanye::findOrFail($data['kampanye_asal_id']);
        $tujuan = Kampanye::findOrFail($data['kampanye_tujuan_id']);

        if (! in_array($asal->status_kampanye, self::SELESAI)) {
            throw ValidationException::withMessages([
                'kampanye_asal_id' => 'Hanya kampanye yang sudah selesai atau ditutup yang sisa dananya dapat dialihkan.',
            ]);
        }

        if (in_array($tujuan->status_kampanye, self::SELESAI)) {
            throw ValidationException::withMessages([
                'kampanye_tujuan_id' => 'Kampanye tujuan tidak boleh berstatus selesai atau ditutup.',
            ]);
        }

        if ($data['nominal'] > $asal->dana_tersedia) {
            throw ValidationException::withMessages([
                'nominal' => 'Nominal melebihi dana tersedia kampanye asal (Rp '.number_format(max($asal->dana_tersedia, 0), 0, ',', '.').').',
            ]);
        }

        AlihDana::create($data + ['user_id' => Auth::id()]);

        return redirect()->route('bendahara.alih-dana.index')->with('success', 'Sisa dana berhasil dialihkan.');
    }
}