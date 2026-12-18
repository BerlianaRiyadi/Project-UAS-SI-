<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pengurus\ProkerController;
use App\Http\Controllers\Pengurus\KampanyeController;
use App\Http\Controllers\Donatur\DonasiController;
use App\Http\Controllers\Donatur\RiwayatController;
use App\Http\Controllers\Bendahara\RiwayatDonasiController;
use App\Http\Controllers\Bendahara\PengeluaranController;
use App\Http\Controllers\Bendahara\AlihDanaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Bendahara\LaporanController as BendaharaLaporanController;
use App\Http\Controllers\Pengurus\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Pengurus\ProfilController;
use App\Http\Controllers\Pengurus\StrukturController;
use App\Http\Controllers\Pengurus\DokumentasiController;
use App\Http\Controllers\PublikController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])->name('laporan.show');
Route::get('/tentang-kami', [PublikController::class, 'tentang'])->name('tentang');
Route::get('/dokumentasi', [PublikController::class, 'dokumentasi'])->name('dokumentasi');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'pengurus'  => redirect()->route('pengurus.dashboard'),
        'bendahara' => redirect()->route('bendahara.dashboard'),
        default     => redirect()->route('donatur.dashboard'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:donatur'])->prefix('donatur')->name('donatur.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'donatur'])->name('dashboard');
    Route::get('/donasi/{kampanye}', [DonasiController::class, 'create'])->name('donasi.create');
    Route::post('/donasi/{kampanye}', [DonasiController::class, 'store'])->name('donasi.store');
    Route::get('/donasi/{donasi}/bayar', [DonasiController::class, 'bayar'])->name('donasi.bayar');
    Route::post('/donasi/{donasi}/proses', [DonasiController::class, 'proses'])->name('donasi.proses');
    Route::get('/donasi/{donasi}/selesai', [DonasiController::class, 'selesai'])->name('donasi.selesai');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
});

Route::middleware(['auth', 'role:pengurus'])->prefix('pengurus')->name('pengurus.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pengurus'])->name('dashboard');
    Route::resource('proker', ProkerController::class)->except('show');
    Route::resource('kampanye', KampanyeController::class)->except('show');
    Route::resource('user', UserController::class)->except('show');
    Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::resource('struktur', StrukturController::class)->except('show');
    Route::resource('dokumentasi', DokumentasiController::class)->except('show');
});

Route::middleware(['auth', 'role:bendahara'])->prefix('bendahara')->name('bendahara.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'bendahara'])->name('dashboard');
    Route::get('/donasi', [RiwayatDonasiController::class, 'index'])->name('donasi.index');
    Route::resource('pengeluaran', PengeluaranController::class)->except('show');
    Route::resource('alih-dana', AlihDanaController::class)->only(['index', 'store']);
    Route::resource('laporan', BendaharaLaporanController::class)->except('show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';