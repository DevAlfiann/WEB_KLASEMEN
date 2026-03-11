<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KlasemenController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PertandinganController;
use App\Http\Controllers\TurnamenController;
use App\Models\PertandinganSilat;


// Halaman User
Route::get('/', [KlasemenController::class, 'index']);
Route::get('/jadwal', [KlasemenController::class, 'jadwal']);
Route::get('/hasil', [KlasemenController::class, 'hasil']);

// Halaman Admin
Route::get('/admin', [AdminController::class, 'dashboard']);

// Simpan hasil pertandingan
Route::post('/admin/simpan', [AdminController::class, 'simpan']);

// Simpan atlet baru
Route::post('/admin/tambah-atlet', [AdminController::class, 'simpanAtlet'])
    ->name('admin.tambah.atlet');
Route::delete('/admin/hapus-atlet/{id}', [AdminController::class, 'hapusAtlet'])
    ->name('admin.hapus.atlet');
Route::delete('/admin/pertandingan/{id}', [AdminController::class,'hapusPertandingan'])
    ->name('admin.hapus.pertandingan');
    Route::put('/admin/update-atlet/{id}', [AdminController::class,'updateAtlet'])
->name('admin.update.atlet');

Route::get('/jadwal', [TurnamenController::class, 'jadwal']);
Route::get('/hasil', [TurnamenController::class, 'hasil']);
Route::get('/bracket', [TurnamenController::class, 'bracket']);

Route::get('/hasil', function () {$pertandingans = PertandinganSilat::with(['merah','biru'])
->orderBy('tanggal','desc')
->get();return view('hasil', compact('pertandingans'));
});