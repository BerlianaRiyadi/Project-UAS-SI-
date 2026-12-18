<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donasi;
use App\Models\Kampanye;

class HomeController extends Controller
{
    public function index()
    {
        $kampanye = Kampanye::with('proker')
            ->where('status', '!=', 'draf')
            ->orderBy('tanggal_mulai')
            ->get();

        $donasiBerhasil = Donasi::whereHas('pembayaran', fn ($q) => $q->where('status', 'berhasil'));
        $totalDonasi   = (clone $donasiBerhasil)->sum('nominal');
        $jumlahDonatur = (clone $donasiBerhasil)->count();

        return view('welcome', compact('kampanye', 'totalDonasi', 'jumlahDonatur'));
    }
}