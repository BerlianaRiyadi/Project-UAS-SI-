<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonasiController extends Controller
{
    private function pastikanPemilik(Donasi $donasi): void
    {
        abort_unless((int) $donasi->user_id === (int) Auth::id(), 403);
    }

    public function create(Kampanye $kampanye)
    {
        if ($kampanye->status_kampanye !== 'aktif') {
            return redirect()->route('home')->with('error', 'Kampanye ini tidak sedang menerima donasi.');
        }

        return view('donatur.donasi.create', compact('kampanye'));
    }

    public function store(Request $request, Kampanye $kampanye)
    {
        if ($kampanye->status_kampanye !== 'aktif') {
            return redirect()->route('home')->with('error', 'Kampanye ini tidak sedang menerima donasi.');
        }

        $data = $request->validate([
            'nama_donatur' => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:100'],
            'no_hp'        => ['nullable', 'string', 'max:20'],
            'nominal'      => ['required', 'integer', 'min:10000'],
            'pesan'        => ['nullable', 'string', 'max:500'],
        ]);

        $donasi = Donasi::create($data + [
            'user_id'     => Auth::id(),
            'kampanye_id' => $kampanye->kampanye_id,
            'is_anonim'   => $request->boolean('is_anonim'),
        ]);

        Pembayaran::create([
            'donasi_id' => $donasi->donasi_id,
            'order_id'  => 'SAN-'.$donasi->donasi_id.'-'.now()->timestamp,
            'status'    => 'pending',
        ]);

        return redirect()->route('donatur.donasi.bayar', $donasi);
    }

    public function bayar(Donasi $donasi)
    {
        $this->pastikanPemilik($donasi);
        $donasi->load('pembayaran', 'kampanye');

        if ($donasi->pembayaran->status !== 'pending') {
            return redirect()->route('donatur.donasi.selesai', $donasi);
        }

        return view('donatur.donasi.bayar', compact('donasi'));
    }

    // SIMULASI pembayaran. Diganti dengan Midtrans saat API dihubungkan.
    public function proses(Request $request, Donasi $donasi)
    {
        abort_unless(app()->environment('local'), 404);
        $this->pastikanPemilik($donasi);

        $pembayaran = $donasi->pembayaran;

        if ($pembayaran->status === 'pending') {
            $data = $request->validate([
                'hasil'  => ['required', 'in:berhasil,gagal,kedaluwarsa'],
                'metode' => ['required', 'in:QRIS,Transfer Bank,E-Wallet'],
            ]);

            $pembayaran->update([
                'status'      => $data['hasil'],
                'metode'      => $data['metode'],
                'waktu_bayar' => $data['hasil'] === 'berhasil' ? now() : null,
            ]);
        }

        return redirect()->route('donatur.donasi.selesai', $donasi);
    }

    public function selesai(Donasi $donasi)
    {
        $this->pastikanPemilik($donasi);
        $donasi->load('pembayaran', 'kampanye');

        return view('donatur.donasi.selesai', compact('donasi'));
    }
}