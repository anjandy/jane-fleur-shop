<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\IsAdmin;

// ==========================================
// 1. RUTE UMUM / PUBLIC (Bisa Diakses Tanpa Login)
// ==========================================
Route::get('/', [MainController::class, 'home'])->name('home');
Route::get('/tentang', [MainController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [MainController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [MainController::class, 'kirimPesan'])->name('kontak.send');
Route::get('/produk', [ProductController::class, 'index'])->name('produk');
Route::get('/detail/{id}', [ProductController::class, 'show'])->name('detail');

// ==========================================
// 2. RUTE OTENTIKASI GUEST (Hanya Diakses Jika BELUM Login)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    
    // Google Auth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
});

// ==========================================
// 3. RUTE MIDDLEWARE AUTH (Harus Login Terlebih Dahulu)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Keranjang & Proses Checkout (Jané Fleur)
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'tambah'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'hapus'])->name('cart.remove');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'proses'])->name('checkout.process');
    Route::post('/success', [CheckoutController::class, 'success'])->name('success');

    // Riwayat Belanja & Detail Bukti Pesanan Pembeli (OrderController)
    Route::get('/riwayat-pesanan', [OrderController::class, 'riwayat'])->name('riwayat.pesanan');
    Route::get('/riwayat-pesanan/{id}', [OrderController::class, 'detailPesanan'])->name('detail.pesanan');

    // ==========================================
    // 4. AREA ADMIN (Hanya Akses Khusus Role Admin)
    // ==========================================
    Route::prefix('admin')->name('admin.')->middleware(IsAdmin::class)->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Products CRUD Admin
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::post('/products/store', [AdminController::class, 'storeProduct'])->name('products.store');
        Route::put('/products/update/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');
        
        // Pengelolaan Orders Oleh Admin
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::post('/orders/{id}/update', [AdminController::class, 'updateOrderStatus'])->name('orders.update');
    });
});