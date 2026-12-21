<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Alyora Boutique & Pertemuan 5 Laravel Fundamental
|--------------------------------------------------------------------------
| Alur: Request -> Route -> Controller -> Model -> Database -> Response
*/

// ==========================================
// RUTE AUTENTIKASI (LOGIN & LOGOUT)
// ==========================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// RUTE DENGAN PROTEKSI AUTENTIKASI (Slide 16)
// ==========================================
Route::middleware('auth')->group(function () {

    // Dashboard & Beranda
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Katalog Produk - Listing (Dapat diakses oleh Admin & Staff)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    // Manajemen Kategori - Listing (Admin & Staff)
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

    // Mutasi & Transaksi Stok (Dapat dicatat oleh Admin & Staff)
    Route::resource('stock-movements', StockMovementController::class)->only(['index', 'create', 'store']);

    // ==========================================
    // KHUSUS ROLE ADMINISTRATOR (Akses Penuh CRUD)
    // ==========================================
    Route::middleware('role:admin')->group(function () {
        // Produk: Tambah, Simpan, Edit, Update, Hapus
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Kategori: Tambah, Update, & Hapus
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    // Detail Produk (Admin & Staff) - diletakkan setelah /products/create agar tidak konflik wildcard
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
});
