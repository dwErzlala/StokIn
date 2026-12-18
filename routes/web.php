<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect root sesuai status autentikasi
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Route Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Route yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Read-only Daftar Barang (dapat diakses admin dan user)
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');

    // Route khusus Admin (RBAC Middleware)
    Route::middleware('role:admin')->group(function () {
        // CRUD Barang (Create, Update, Delete)
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

        // CRUD Kategori
        Route::resource('categories', CategoryController::class)->except(['show']);

        // CRUD Manajemen Pengguna
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Detail Barang (diletakkan setelah /items/create agar tidak bentrok)
    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
});
