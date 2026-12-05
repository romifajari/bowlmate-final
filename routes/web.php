<?php

use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\ComplaintController as CustomerComplaintController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\OutletController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\Staff\CategoryController;
use App\Http\Controllers\Staff\ComplaintController as StaffComplaintController;
use App\Http\Controllers\Staff\MenuController as StaffMenuController;
use App\Http\Controllers\Staff\OrderController as StaffOrderController;
use App\Http\Controllers\Staff\OutletController as StaffOutletController;
use App\Http\Controllers\Staff\PromotionController as StaffPromotionController;
use App\Http\Controllers\Staff\ReportController;
use App\Http\Controllers\Staff\StockInController;
use App\Http\Controllers\Staff\TableController;
use App\Http\Controllers\Staff\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/katalog', [PublicCatalogController::class, 'index'])->name('public.katalog');
Route::get('/katalog/{menu}', [PublicCatalogController::class, 'show'])->name('public.katalog.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
    Route::match(['put', 'patch'], '/profil', [ProfileController::class, 'update'])->name('profil.ubah');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/outlets', [OutletController::class, 'index'])->name('customer.outlets');
    Route::get('/outlets/{id}/meja', [OutletController::class, 'meja'])->name('customer.meja');
    Route::get('/menu', [MenuController::class, 'index'])->name('customer.menu');
    Route::get('/menu/{id}', [MenuController::class, 'show'])->name('customer.menu.show');

    Route::get('/keranjang', [CartController::class, 'index'])->name('customer.keranjang');
    Route::post('/keranjang', [CartController::class, 'store'])->name('customer.keranjang.tambah');
    Route::patch('/keranjang/{id}', [CartController::class, 'update'])->name('customer.keranjang.ubah');
    Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])->name('customer.keranjang.hapus');

    Route::get('/checkout', [OrderController::class, 'checkout'])->name('customer.checkout');
    Route::post('/pesanan', [OrderController::class, 'store'])->name('customer.pesanan.simpan');
    Route::get('/pesanan/{id}', [OrderController::class, 'show'])->name('customer.pesanan');
    Route::get('/pesanan/{id}/status', [OrderController::class, 'status'])->name('customer.pesanan.status');
    Route::get('/riwayat', [OrderController::class, 'riwayat'])->name('customer.riwayat');

    Route::get('/ulasan', [CustomerReviewController::class, 'index'])->name('customer.ulasan');
    Route::post('/pesanan/{order}/ulasan', [CustomerReviewController::class, 'store'])->name('customer.ulasan.simpan');

    Route::get('/komplain', [CustomerComplaintController::class, 'index'])->name('customer.komplain.index');
    Route::get('/komplain/create', [CustomerComplaintController::class, 'create'])->name('customer.komplain.create');
    Route::post('/komplain', [CustomerComplaintController::class, 'store'])->name('customer.komplain.store');
    Route::get('/komplain/{complaint}', [CustomerComplaintController::class, 'show'])->name('customer.komplain.show');
});

Route::prefix('staff')->middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/', fn () => redirect()->route('staff.pesanan'))->name('staff');

    Route::get('/outlet', [StaffOutletController::class, 'edit'])->name('staff.outlet');
    Route::put('/outlet', [StaffOutletController::class, 'update'])->name('staff.outlet.ubah');

    Route::get('/pesanan', [StaffOrderController::class, 'index'])->name('staff.pesanan');
    Route::get('/pesanan-selesai', [StaffOrderController::class, 'selesai'])->name('staff.pesanan.selesai');
    Route::get('/pesanan/{order}', [StaffOrderController::class, 'show'])->name('staff.pesanan.detail');
    Route::patch('/pesanan/{order}/status', [StaffOrderController::class, 'updateStatus'])->name('staff.pesanan.status');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('staff.transaksi');
    Route::patch('/transaksi/{payment}/konfirmasi', [TransaksiController::class, 'confirm'])->name('staff.transaksi.konfirmasi');

    Route::patch('/menu/{menu}/ketersediaan', [StaffMenuController::class, 'ketersediaan'])->name('staff.menu.ketersediaan');
    Route::resource('menu', StaffMenuController::class)->except('show')->names('staff.menu');
    Route::resource('promo', StaffPromotionController::class)->except('show')
        ->parameters(['promo' => 'promotion'])
        ->names('staff.promo');
    Route::resource('kategori', CategoryController::class)->except('show')
        ->parameters(['kategori' => 'category'])
        ->names('staff.kategori');
    Route::resource('meja', TableController::class)->except('show')
        ->parameters(['meja' => 'table'])
        ->names('staff.meja');

    Route::get('/stock-in', [StockInController::class, 'index'])->name('staff.stock-in.index');
    Route::get('/stock-in/create', [StockInController::class, 'create'])->name('staff.stock-in.create');
    Route::post('/stock-in', [StockInController::class, 'store'])->name('staff.stock-in.store');
    Route::get('/stock-in/{stockIn}', [StockInController::class, 'show'])->name('staff.stock-in.show');

    Route::get('/komplain', [StaffComplaintController::class, 'index'])->name('staff.komplain.index');
    Route::get('/komplain/{complaint}', [StaffComplaintController::class, 'show'])->name('staff.komplain.show');
    Route::patch('/komplain/{complaint}', [StaffComplaintController::class, 'update'])->name('staff.komplain.update');

    Route::get('/laporan', [ReportController::class, 'index'])->name('staff.laporan');
});

require __DIR__.'/auth.php';
