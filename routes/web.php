<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AdminProfileController; // Tambahkan ini
use Illuminate\Support\Facades\Route;

// Rute Publik (Katalog)
Route::get('/', [CatalogController::class, 'index']);

// Rute Bawaan Breeze untuk Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// RUTE PRIVAT ADMIN UMKM (Dilindungi Middleware)
Route::middleware('auth')->group(function () {
    // Rute bawaan Breeze (biarkan saja)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin/produk', [App\Http\Controllers\AdminProductController::class, 'index'])->name('admin.produk.index');
    Route::get('/admin/produk/{product}/edit', [App\Http\Controllers\AdminProductController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/admin/produk/{product}', [App\Http\Controllers\AdminProductController::class, 'update'])->name('admin.produk.update');
    Route::delete('/admin/produk/{product}', [App\Http\Controllers\AdminProductController::class, 'destroy'])->name('admin.produk.destroy');

    // RUTE MANAJEMEN KATEGORI
    Route::get('/admin/kategori', [App\Http\Controllers\AdminCategoryController::class, 'index'])->name('admin.kategori.index');
    Route::post('/admin/kategori', [App\Http\Controllers\AdminCategoryController::class, 'store'])->name('admin.kategori.store');
    Route::put('/admin/kategori/{category}', [App\Http\Controllers\AdminCategoryController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/admin/kategori/{category}', [App\Http\Controllers\AdminCategoryController::class, 'destroy'])->name('admin.kategori.destroy');
    
    // RUTE MANAJEMEN PRODUK
    Route::get('/admin/produk', [App\Http\Controllers\AdminProductController::class, 'index'])->name('admin.produk.index');
    Route::get('/admin/produk/tambah', [App\Http\Controllers\AdminProductController::class, 'create'])->name('admin.produk.create');
    Route::post('/admin/produk', [App\Http\Controllers\AdminProductController::class, 'store'])->name('admin.produk.store');
    
    // RUTE BARU KITA: Pengaturan Toko UMKM
    Route::get('/admin/toko', [AdminProfileController::class, 'edit'])->name('admin.toko.edit');
    Route::post('/admin/toko', [AdminProfileController::class, 'update'])->name('admin.toko.update');
    
    
});

require __DIR__.'/auth.php';