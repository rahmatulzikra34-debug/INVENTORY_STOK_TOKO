<?php
use App\Http\Controllers\{ApiStokController, AuthController, DashboardController, LaporanController, ProdukController, PurchaseOrderController, ScanController, StokController, SupplierController, UserController};
use App\Http\Middleware\Admin;
use App\Http\Middleware\ApiKey;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/scan', [ScanController::class, 'index'])->name('scan');
    Route::post('/scan/hubungkan', [ScanController::class, 'hubungkan'])->name('scan.hubungkan');
    Route::post('/scan/{produk}/stok', [ScanController::class, 'stok'])->name('scan.stok');
    Route::get('/po', [PurchaseOrderController::class, 'index'])->name('po');
    Route::post('/po', [PurchaseOrderController::class, 'store'])->name('po.store');
    Route::post('/po/{po}/lanjut', [PurchaseOrderController::class, 'lanjut'])->name('po.lanjut');
    Route::get('/kartu', [StokController::class, 'kartu'])->name('kartu');
    Route::get('/opname', [StokController::class, 'opname'])->name('opname');
    Route::post('/opname', [StokController::class, 'opnameSimpan'])->name('opname.simpan');
    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier');
    Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
    Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
    Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/{jenis}.csv', [LaporanController::class, 'csv'])->name('laporan.csv');
    Route::middleware(Admin::class)->group(function () {
        Route::get('/pengguna', [UserController::class, 'index'])->name('users');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});

Route::prefix('api/stok')->middleware(ApiKey::class)->withoutMiddleware(VerifyCsrfToken::class)->group(function () {
    Route::get('hampir-expired', [ApiStokController::class, 'hampirExpired']);
    Route::get('{sku}', [ApiStokController::class, 'show']);
    Route::post('keluar', [ApiStokController::class, 'keluar']);
    Route::post('retur-masuk', [ApiStokController::class, 'returMasuk']);
});
