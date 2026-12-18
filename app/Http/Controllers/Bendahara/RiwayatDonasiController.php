<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class RiwayatDonasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Donasi::with('kampanye', 'pembayaran')->latest('donasi_id');

        if ($request->filled('kampanye_id')) {
            $query->where('kampanye_id', $request->kampanye_id);
        }

        if ($request->filled('status')) {
            $query->whereHas('pembayaran', fn ($q) => $q->where('status', $request->status));
        }

        if ($request->filled('q')) {
            $kata = '%'.$request->q.'%';
            $query->where(fn ($q) => $q->where('nama_donatur', 'like', $kata)->orWhere('email', 'like', $kata));
        }

        $donasi = $query->paginate(15)->withQueryString();

        $berhasil       = Donasi::whereHas('pembayaran', fn ($q) => $q->where('status', 'berhasil'));
        $totalBerhasil  = (clone $berhasil)->sum('nominal');
        $jumlahBerhasil = (clone $berhasil)->count();
        $jumlahPending  = Pembayaran::where('status', 'pending')->count();

        $daftarKampanye = Kampanye::orderBy('judul')->get(['kampanye_id', 'judul']);

        return view('bendahara.donasi.index', compact(
            'donasi', 'totalBerhasil', 'jumlahBerhasil', 'jumlahPending', 'daftarKampanye'
        ));
    }
}