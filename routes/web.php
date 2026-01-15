<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminDashboardController; // Penting untuk Dashboard
use Illuminate\Support\Facades\Auth;

// 1. Halaman awal otomatis diarahkan ke Login
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Rute bawaan Laravel UI (Login, Register, Logout)
Auth::routes();

// 3. GRUP UNTUK USER YANG SUDAH LOGIN
Route::middleware(['auth'])->group(function () {
    
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Rute Produk untuk semua user (Customer & Admin)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

    // Rute Keranjang Belanja
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove'); 
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // 4. GRUP KHUSUS ADMIN (Hanya bisa diakses jika is_admin = 1)
    Route::middleware(['admin'])->group(function () {
        
        // Dashboard Statistik Bisnis
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Manajemen Data Produk (Pintu belakang yang dijaga satpam admin)
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

});