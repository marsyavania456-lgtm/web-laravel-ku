<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController;

// Redirect root ke login
Route::get('/', fn() => redirect('/login'));

// ─── AUTH (via Breeze) ───────────────────────────────────────────────────────
// Redirect setelah login ke /dashboard
// Edit: app/Http/Controllers/Auth/AuthenticatedSessionController.php
// return redirect()->intended('/dashboard');

// ─── AUTHENTICATED ───────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Breeze)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── PRODUK (tampilan user) ─────────────────────────────────────────────
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');

    // ── KERANJANG ──────────────────────────────────────────────────────────
    Route::get('/keranjang', [TransaksiController::class, 'keranjang'])->name('keranjang');
    Route::post('/keranjang/{id}', [TransaksiController::class, 'tambahKeranjang'])->name('keranjang.tambah');
    Route::post('/keranjang/{id}/update', [TransaksiController::class, 'updateKeranjang'])->name('keranjang.update');
    Route::get('/keranjang/{id}/hapus', [TransaksiController::class, 'hapusKeranjang'])->name('keranjang.hapus');

    // ── TRANSAKSI (user) ───────────────────────────────────────────────────
    Route::get('/checkout', [TransaksiController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/proses', [TransaksiController::class, 'proses'])->name('checkout.proses');
    Route::get('/transaksi/sukses', [TransaksiController::class, 'sukses'])->name('transaksi.sukses');
    Route::get('/transaksi/riwayat', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'detail'])->name('transaksi.detail');
    Route::get('/transaksi/{id}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');

    // ─────────────────────────────────────────────────────────────────────────
    // ── ADMIN ONLY ────────────────────────────────────────────────────────────
    // ─────────────────────────────────────────────────────────────────────────
    Route::middleware('admin')->group(function () {

        // Admin Panel
        Route::get('/admin', fn() => view('admin.index'))->name('admin.index');

        // Produk CRUD (admin)
        Route::get('/admin/produk', [ProdukController::class, 'adminIndex'])->name('admin.produk.index');
        Route::get('/admin/produk/create', [ProdukController::class, 'create'])->name('admin.produk.create');
        Route::post('/admin/produk', [ProdukController::class, 'store'])->name('admin.produk.store');
        Route::get('/admin/produk/{id}/edit', [ProdukController::class, 'edit'])->name('admin.produk.edit');
        Route::post('/admin/produk/{id}', [ProdukController::class, 'update'])->name('admin.produk.update');
        Route::get('/admin/produk/{id}/hapus', [ProdukController::class, 'destroy'])->name('admin.produk.destroy');

        // Transaksi (admin)
        Route::get('/admin/transaksi', [TransaksiController::class, 'adminIndex'])->name('admin.transaksi.index');
        Route::get('/admin/transaksi/{id}', [TransaksiController::class, 'adminDetail'])->name('admin.transaksi.detail');
        Route::post('/admin/transaksi/{id}/status', [TransaksiController::class, 'ubahStatus'])->name('admin.transaksi.status');

        // Users CRUD
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::post('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
        Route::get('/admin/users/{id}/hapus', [UserController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('/admin/users/{id}/reset', [UserController::class, 'resetPassword'])->name('admin.users.reset');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

        // Setting
        Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
        Route::post('/setting', [SettingController::class, 'update'])->name('setting.update');
    });
});

require __DIR__.'/auth.php';