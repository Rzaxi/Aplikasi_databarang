<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/dashboard');
});

// Barang Routes


// Semua role utama dalam satu group agar administrator bisa akses semua fitur
Route::middleware(['authcheck', 'role:administrator,admin_gudang,kepala_gudang'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Barang & Kategori (administrator, admin_gudang)
    Route::get('/barang', [\App\Http\Controllers\BarangViewController::class, 'index'])->name('barang.index');
    Route::get('/barang/create', [\App\Http\Controllers\BarangViewController::class, 'create'])->name('barang.create');
    Route::get('/barang/{id}/edit', [\App\Http\Controllers\BarangViewController::class, 'edit'])->name('barang.edit');
    Route::post('/barang/store', [\App\Http\Controllers\BarangViewController::class, 'store'])->name('barang.store');
    Route::put('/barang/{id}', [\App\Http\Controllers\BarangViewController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [\App\Http\Controllers\BarangViewController::class, 'destroy'])->name('barang.destroy');
    Route::get('/barang/list', [\App\Http\Controllers\BarangViewController::class, 'getList'])->name('barang.list');
    Route::get('/kategori', [\App\Http\Controllers\KategoriViewController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create', [\App\Http\Controllers\KategoriViewController::class, 'create'])->name('kategori.create');
    Route::get('/kategori/{id}/edit', [\App\Http\Controllers\KategoriViewController::class, 'edit'])->name('kategori.edit');

    // Stok (administrator, admin_gudang)
    Route::get('/stok', [\App\Http\Controllers\StokViewController::class, 'index'])->name('stok.index');
    Route::get('/stok/masuk', [\App\Http\Controllers\StokViewController::class, 'masuk'])->name('stok.masuk');
    Route::get('/stok/keluar', [\App\Http\Controllers\StokViewController::class, 'keluar'])->name('stok.keluar');
    Route::get('/stok/list', [\App\Http\Controllers\StokViewController::class, 'getList'])->name('stok.list');
    Route::get('/stok/masuk/create', [\App\Http\Controllers\StokViewController::class, 'createMasuk'])->name('stok.create.masuk');
    Route::get('/stok/keluar/create', [\App\Http\Controllers\StokViewController::class, 'createKeluar'])->name('stok.create.keluar');
    Route::get('/stok/{id}/edit', [\App\Http\Controllers\StokViewController::class, 'edit'])->name('stok.edit');
    Route::post('/stok', [\App\Http\Controllers\StokViewController::class, 'store'])->name('stok.store');
    Route::put('/stok/{id}', [\App\Http\Controllers\StokViewController::class, 'update'])->name('stok.update');
    Route::delete('/stok/{id}', [\App\Http\Controllers\StokViewController::class, 'destroy'])->name('stok.destroy');

    // Laporan (administrator, kepala_gudang)
    Route::get('/laporan/stok', [\App\Http\Controllers\StokViewController::class, 'laporanStok'])->name('laporan.stok');
    Route::get('/laporan/masuk', [\App\Http\Controllers\StokViewController::class, 'laporanMasuk'])->name('laporan.masuk');
    Route::get('/laporan/keluar', [\App\Http\Controllers\StokViewController::class, 'laporanKeluar'])->name('laporan.keluar');

    // Bantuan
    Route::get('/bantuan/tentang', function() { return view('bantuan.tentang'); })->name('bantuan.tentang');

    // Management User (administrator saja)
    Route::middleware('role:administrator')->group(function () {
        Route::resource('users', \App\Http\Controllers\UserController::class);
    });
});

// Auth Routes
Route::get('/login', [\App\Http\Controllers\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\LoginController::class, 'login']);
Route::get('/logout', [\App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

// Web API Routes - Publik tanpa autentikasi
Route::prefix('web-api')->group(function () {
    // Auth Routes
    Route::post('/register', [\App\Http\Controllers\WebApiController::class, 'register']);
    Route::post('/login', [\App\Http\Controllers\WebApiController::class, 'login']);
    
    // User Management Routes
    Route::get('/users', [\App\Http\Controllers\WebApiController::class, 'getAllUsers']);
    Route::get('/users/{id}', [\App\Http\Controllers\WebApiController::class, 'getUser']);
    Route::put('/users/{id}', [\App\Http\Controllers\WebApiController::class, 'updateUser']);
    Route::delete('/users/{id}', [\App\Http\Controllers\WebApiController::class, 'deleteUser']);
    
    // Barang Routes
    Route::get('/barang/search', [\App\Http\Controllers\WebApiController::class, 'searchBarang']); // Harus didefinisikan sebelum rute dengan parameter
    Route::get('/barang', [\App\Http\Controllers\WebApiController::class, 'getAllBarang']);
    Route::post('/barang', [\App\Http\Controllers\WebApiController::class, 'storeBarang']);
    Route::get('/barang/{id}', [\App\Http\Controllers\WebApiController::class, 'getBarang']);
    Route::put('/barang/{id}', [\App\Http\Controllers\WebApiController::class, 'updateBarang']);
    Route::delete('/barang/{id}', [\App\Http\Controllers\WebApiController::class, 'deleteBarang']);
    
    // Kategori Routes
    Route::get('/kategori', [\App\Http\Controllers\WebApiController::class, 'getAllKategori']);
    Route::post('/kategori', [\App\Http\Controllers\WebApiController::class, 'storeKategori']);
    Route::get('/kategori/{id}', [\App\Http\Controllers\WebApiController::class, 'getKategori']);
    Route::put('/kategori/{id}', [\App\Http\Controllers\WebApiController::class, 'updateKategori']);
    Route::delete('/kategori/{id}', [\App\Http\Controllers\WebApiController::class, 'deleteKategori']);
    
    // Stok Routes
    Route::get('/stok', [\App\Http\Controllers\WebApiController::class, 'getAllStok']);
    Route::post('/stok', [\App\Http\Controllers\WebApiController::class, 'storeStok']);
    Route::get('/stok/{id}', [\App\Http\Controllers\WebApiController::class, 'getStok']);
    Route::put('/stok/{id}', [\App\Http\Controllers\WebApiController::class, 'updateStok']);
    Route::delete('/stok/{id}', [\App\Http\Controllers\WebApiController::class, 'deleteStok']);
    Route::post('/stok/masuk', [\App\Http\Controllers\WebApiController::class, 'stokMasuk']);
    Route::post('/stok/keluar', [\App\Http\Controllers\WebApiController::class, 'stokKeluar']);
    
    // Protected Routes - memerlukan autentikasi
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [\App\Http\Controllers\WebApiController::class, 'logout']);
        Route::get('/profile', [\App\Http\Controllers\WebApiController::class, 'profile']);
    });
});

// Dashboard Routes
Route::middleware(['authcheck'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard/data', [\App\Http\Controllers\DashboardController::class, 'getData']);
    
    // User Management Routes
    Route::resource('users', \App\Http\Controllers\UserController::class);

    // API Routes
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::prefix('api')->group(function () {
            Route::post('/barang', [\App\Http\Controllers\Api\BarangController::class, 'store']);
            Route::get('/barang', [\App\Http\Controllers\Api\BarangController::class, 'index']);
            Route::get('/barang/{id}', [\App\Http\Controllers\Api\BarangController::class, 'show']);
            Route::put('/barang/{id}', [\App\Http\Controllers\Api\BarangController::class, 'update']);
            Route::delete('/barang/{id}', [\App\Http\Controllers\Api\BarangController::class, 'destroy']);

            Route::get('/kategori', [\App\Http\Controllers\Api\KategoriController::class, 'index']);
        });
    });
});
