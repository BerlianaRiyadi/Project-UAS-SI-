<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\Laporan;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Proker;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function donatur()
    {
        $berhasil = Donasi::where('user_id', Auth::id())
            ->whereHas('pembayaran', fn ($q) => $q->where('status', 'berhasil'));

        $totalSaya  = (clone $berhasil)->sum('nominal');
        $jumlahSaya = (clone $berhasil)->count();

        $terbaru = Donasi::with('kampanye', 'pembayaran')
            ->where('user_id', Auth::id())
            ->latest('donasi_id')->take(5)->get();

        $kampanyeAktif = Kampanye::with('proker')
            ->where('status', 'aktif')->get()
            ->filter(fn ($k) => $k->status_kampanye === 'aktif')->values();

        return view('donatur.dashboard', compact('totalSaya', 'jumlahSaya', 'terbaru', 'kampanyeAktif'));
    }

    public function pengurus()
    {
        return view('pengurus.dashboard', [
            'jumlahProker'   => Proker::count(),
            'prokerBerjalan' => Proker::where('status', 'berjalan')->count(),
            'kampanyeAktif'  => Kampanye::where('status', 'aktif')->get()
                                    ->filter(fn ($k) => $k->status_kampanye === 'aktif')->count(),
            'jumlahUser'     => User::count(),
            'laporanTerbit'  => Laporan::dipublikasikan()->count(),
        ]);
    }

    public function bendahara()
    {
        $berhasil = Donasi::whereHas('pembayaran', fn ($q) => $q->where('status', 'berhasil'));

        $totalDonasi      = (clone $berhasil)->sum('nominal');
        $totalPengeluaran = Pengeluaran::sum('nominal');
        $pending          = Pembayaran::where('status', 'pending')->count();

        $terbaru = Donasi::with('kampanye', 'pembayaran')->latest('donasi_id')->take(5)->get();

        return view('bendahara.dashboard', compact('totalDonasi', 'totalPengeluaran', 'pending', 'terbaru'));
    }
}