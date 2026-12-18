<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporan = Laporan::dipublikasikan()
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis', $request->jenis))
            ->latest('laporan_id')
            ->paginate(9)->withQueryString();

        return view('laporan.index', compact('laporan'));
    }

    public function show(Laporan $laporan)
    {
        abort_unless($laporan->status === 'dipublikasikan', 404);

        return view('laporan.show', compact('laporan'));
    }
}