<?php

use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\FeedbackController as CustomerFeedbackController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\OutletController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\Staff\CategoryController;
use App\Http\Controllers\Staff\FeedbackController as StaffFeedbackController;
use App\Http\Controllers\Staff\MenuController as StaffMenuController;
use App\Http\Controllers\Staff\OrderController as StaffOrderController;
use App\Http\Controllers\Staff\OutletController as StaffOutletController;
use App\Http\Controllers\Staff\PromotionController as StaffPromotionController;
use App\Http\Controllers\Staff\ReportController;
use App\Http\Controllers\Staff\RevenueController;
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
    Route::post('/outlets/{id}/meja/kursi', [OutletController::class, 'seats'])->name('customer.meja.kursi');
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
    Route::get('/pesanan/{order}/ulasan', [CustomerReviewController::class, 'show'])->name('customer.ulasan.pesanan');
    Route::post('/pesanan/{order}/ulasan', [CustomerReviewController::class, 'store'])->name('customer.ulasan.simpan');

    Route::get('/masukan', [CustomerFeedbackController::class, 'index'])->name('customer.feedback.index');
    Route::get('/masukan/create', [CustomerFeedbackController::class, 'create'])->name('customer.feedback.create');
    Route::post('/masukan', [CustomerFeedbackController::class, 'store'])->name('customer.feedback.store');
    Route::get('/masukan/{feedback}', [CustomerFeedbackController::class, 'show'])->name('customer.feedback.show');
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

    Route::get('/masukan', [StaffFeedbackController::class, 'index'])->name('staff.feedback.index');
    Route::get('/masukan/{feedback}', [StaffFeedbackController::class, 'show'])->name('staff.feedback.show');
    Route::patch('/masukan/{feedback}', [StaffFeedbackController::class, 'update'])->name('staff.feedback.update');

    Route::get('/laporan', [ReportController::class, 'index'])->name('staff.laporan');
    Route::get('/pendapatan', [RevenueController::class, 'index'])->name('staff.pendapatan');
});

require __DIR__.'/auth.php';
