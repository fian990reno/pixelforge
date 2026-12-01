<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\HomepageController as AdminHomepageController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes - PixelForge
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC ROUTES (Halaman Pengunjung Umum)
// ==========================================
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/catalog', [PublicController::class, 'catalog'])->name('catalog');
Route::get('/upcoming', [PublicController::class, 'upcoming'])->name('upcoming');
Route::get('/game/{slug}', [PublicController::class, 'detail'])->name('game.detail');


// ==========================================
// 2. AUTHENTICATION ROUTES (Login, Register, Logout)
// ==========================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Menggunakan RegisterController agar proses pendaftaran tersimpan ke database PostgreSQL dengan benar
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


// ==========================================
// 3. MEMBER / USER ROUTES (Harus Login)
// ==========================================
Route::middleware(['auth'])->group(function () {
    // Wishlist Management
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{game}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});


// ==========================================
// 4. ADMIN ROUTES (Auth + Admin Middleware)
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Games & Categories
    Route::resource('games', AdminGameController::class);
    Route::resource('categories', AdminCategoryController::class);
    
    // Homepage & Banner Management (Tambahan baru sesuai modul admin)
    Route::get('/homepage', [AdminHomepageController::class, 'index'])->name('homepage.index');
    Route::post('/homepage/banner', [AdminHomepageController::class, 'updateBanner'])->name('homepage.banner');
    Route::post('/homepage/featured', [AdminHomepageController::class, 'updateFeatured'])->name('homepage.featured');

    // Laporan / Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
});