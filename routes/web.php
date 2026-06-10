<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicKatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::view('/komoditas', 'komoditas')->name('komoditas');
Route::view('/cara-order', 'cara-order')->name('cara-order');
Route::view('/legalitas', 'legalitas')->name('legalitas');
Route::get('/katalog/{id}/cetak-spesifikasi', [PublicKatalogController::class, 'cetakSpesifikasi'])
    ->name('katalog.cetak-spesifikasi');
Route::get('/katalog', [PublicKatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{slug}/download-sph', [PublicKatalogController::class, 'generateSPH'])->name('katalog.download-sph');
Route::get('/katalog/{product:slug}', [PublicKatalogController::class, 'show'])->name('katalog.show');


// Grup Route Admin (Wajib Login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Route CRUD Kategori & Produk Otomatis
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    
    // Perbaikan sub-name di sini agar sinkron dengan resource products di atas
    Route::prefix('admin/products')->name('products.')->group(function () {
        // Hasilnya: route('products.image.set-primary')
        Route::patch('/image/{image}/set-primary', [ProductController::class, 'setPrimaryImage'])->name('image.set-primary');
        
        // Hasilnya: route('products.image.destroy')
        Route::delete('/image/{image}', [ProductController::class, 'destroyImage'])->name('image.destroy');
    });
});

require __DIR__.'/auth.php';