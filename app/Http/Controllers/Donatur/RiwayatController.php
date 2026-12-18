<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $donasi = Donasi::with('kampanye', 'pembayaran')
            ->where('user_id', Auth::id())
            ->latest('donasi_id')
            ->paginate(10);

        return view('donatur.riwayat.index', compact('donasi'));
    }
}