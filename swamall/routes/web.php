<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StoreSettingController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\GuestOrderController;
use Illuminate\Support\Facades\Route;

// HALAMAN PEMBELI
Route::get('/', [HomeController::class, 'index'])->name('home');

// CHECKOUT PEMBELI
Route::post('/checkout', [GuestOrderController::class, 'store'])
    ->name('checkout.store');

// BUKTI / DETAIL PESANAN
Route::get('/pesanan/{order_code}', [GuestOrderController::class, 'show'])
    ->name('home.order');

Route::get('/admin', function () {
    return view('admin.admin');
});

// Route::get('/pesanan', function () {
//     return view('admin.pesanan');
// });

// Route::get('/produk', function () {
//     return view('admin.produk');
// });

// Route::get('/kategori', function () {
//     return view('admin.kategori');
// });

// Route::get('/penjualan', function () {
//     return view('admin.penjualan');
// });

// Route::get('/riwayat-transaksi', function () {
//     return view('admin.riwayatt');
// });

Route::get('/pengaturan', function () {
    return view('admin.pengaturan');
})->name('pengaturan');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');



// Untuk Kategori
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::post('/categories', [CategoryController::class, 'store'])
    ->name('categories.store');

Route::put('/categories/{id}', [CategoryController::class, 'update'])
    ->name('categories.update');

Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');


// Untuk Produk

Route::get('/produk', [ProductController::class, 'index'])
    ->name('produk.index');

Route::post('/produk', [ProductController::class, 'store'])
    ->name('produk.store');

Route::put('/produk/{id}', [ProductController::class, 'update'])
    ->name('produk.update');

Route::delete('/produk/{id}', [ProductController::class, 'destroy'])
    ->name('produk.destroy');

// Untuk Payment

Route::get('/metode-pembayaran', [PaymentMethodController::class, 'index'])
    ->name('payment-methods.index');

Route::post('/metode-pembayaran', [PaymentMethodController::class, 'store'])
    ->name('payment-methods.store');

Route::put('/metode-pembayaran/{id}', [PaymentMethodController::class, 'update'])
    ->name('payment-methods.update');

Route::delete('/metode-pembayaran/{id}', [PaymentMethodController::class, 'destroy'])
    ->name('payment-methods.destroy');

// Untuk Stock Movement

Route::get('/stok', [StockMovementController::class, 'index'])
    ->name('stok.index');

Route::post('/stok', [StockMovementController::class, 'store'])
    ->name('stok.store');

// Untuk Pesanan
Route::get('/pesanan', [OrderController::class, 'index'])
    ->name('pesanan.index');

Route::get('/pesanan/{id}/detail', [OrderController::class, 'detail'])
    ->name('pesanan.detail');

Route::post('/pesanan/{id}/status', [OrderController::class, 'updateStatus'])
    ->name('pesanan.status');

Route::post('/pesanan/{id}/bayar', [OrderController::class, 'pay'])
    ->name('pesanan.bayar');

    // Untuk Penjualan
    Route::get('/penjualan', [SaleController::class, 'index'])
    ->name('penjualan.index');

Route::get('/penjualan/{id}/detail', [SaleController::class, 'detail'])
    ->name('penjualan.detail');

Route::get('/penjualan/export', [SaleController::class, 'export'])
    ->name('penjualan.export');


    // Riwayat Transaksi
Route::get('/riwayat-transaksi', [TransactionHistoryController::class, 'index'])
    ->name('riwayat-transaksi.index');

Route::get('/riwayat-transaksi/{id}/detail', [TransactionHistoryController::class, 'detail'])
    ->name('riwayat-transaksi.detail');

  // Pengaturan
// HALAMAN PENGATURAN
Route::get('/pengaturan', [StoreSettingController::class, 'index'])
    ->name('pengaturan');

// INFORMASI TOKO
Route::post('/pengaturan/informasi-toko', [StoreSettingController::class, 'updateStore'])
    ->name('pengaturan.store');

// OPERASIONAL
Route::post('/pengaturan/operasional', [StoreSettingController::class, 'updateOperational'])
    ->name('pengaturan.operasional');

// PENGATURAN PESANAN
Route::post('/pengaturan/pesanan', [StoreSettingController::class, 'updateOrder'])
    ->name('pengaturan.pesanan');

// AKUN ADMIN
Route::post('/pengaturan/akun-admin', [StoreSettingController::class, 'updateAccount'])
    ->name('pengaturan.akun');

// PREFERENSI
Route::post('/pengaturan/preferensi', [StoreSettingController::class, 'updatePreference'])
    ->name('pengaturan.preferensi');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
