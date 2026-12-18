<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use App\Models\Profil;
use App\Models\Struktur;

class PublikController extends Controller
{
    public function tentang()
    {
        return view('publik.tentang', [
            'profil'   => Profil::first(),
            'struktur' => Struktur::orderBy('urutan')->orderBy('struktur_id')->get(),
        ]);
    }

    public function dokumentasi()
    {
        return view('publik.dokumentasi', [
            'dokumentasi' => Dokumentasi::with('proker')->latest('tanggal')->paginate(12),
        ]);
    }
}