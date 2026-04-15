<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\PengaduanController as SiswaPengaduan;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduan;
use App\Http\Controllers\Admin\UserController as AdminUser;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', fn() => redirect()->route('login'));

// Auth Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Siswa Routes
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');

    Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
        Route::get('/',           [SiswaPengaduan::class, 'index'])->name('index');
        Route::get('/buat',       [SiswaPengaduan::class, 'create'])->name('create');
        Route::post('/',          [SiswaPengaduan::class, 'store'])->name('store');
        Route::get('/{id}',       [SiswaPengaduan::class, 'show'])->name('show');
        Route::get('/{id}/edit',  [SiswaPengaduan::class, 'edit'])->name('edit');
        Route::put('/{id}',       [SiswaPengaduan::class, 'update'])->name('update');
    });
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
        Route::get('/',       [AdminPengaduan::class, 'index'])->name('index');
        Route::get('/{id}',   [AdminPengaduan::class, 'show'])->name('show');
        Route::put('/{id}',   [AdminPengaduan::class, 'update'])->name('update');
    });

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/',       [AdminUser::class, 'index'])->name('index');
        Route::put('/{id}/toggle-role', [AdminUser::class, 'toggleRole'])->name('toggleRole');
    });
});
