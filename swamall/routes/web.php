<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/admin', function () {
    return view('admin.admin');
});

Route::get('/pesanan', function () {
    return view('admin.pesanan');
});

Route::get('/produk', function () {
    return view('admin.produk');
});

Route::get('/kategori', function () {
    return view('admin.kategori');
});

Route::get('/penjualan', function () {
    return view('admin.penjualan');
});

Route::get('/riwayat-transaksi', function () {
    return view('admin.riwayatt');
});

Route::get('/pengaturan', function () {
    return view('admin.pengaturan');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
