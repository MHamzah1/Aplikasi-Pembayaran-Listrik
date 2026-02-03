<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenggunaanController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\PembayaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Routes untuk Aplikasi Pembayaran Listrik - dengan middleware auth
Route::middleware('auth')->group(function () {
    Route::resource('level', LevelController::class)->parameters(['level' => 'level:id_level']);
    Route::resource('tarif', TarifController::class)->parameters(['tarif' => 'tarif:id_tarif']);
    Route::resource('pelanggan', PelangganController::class)->parameters(['pelanggan' => 'pelanggan:id_pelanggan']);
    Route::resource('penggunaan', PenggunaanController::class)->parameters(['penggunaan' => 'penggunaan:id_penggunaan']);
    Route::get('tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
    Route::get('tagihan/{tagihan}', [TagihanController::class, 'show'])->name('tagihan.show');
    Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('pembayaran/create/{tagihan}', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    
    Route::get('/dashboard', function () {
        return redirect()->route('level.index');
    })->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
