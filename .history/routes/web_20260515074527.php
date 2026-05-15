<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

// Route default - arahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes (tanpa middleware)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (perlu login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/keranjang', function () {
        return view('keranjang');
    })->name('keranjang');
    Route::get('/detail/{id}', [ProductController::class, 'detail'])->name('detail');
    Route::get('/checkout', function () {
        return view('checkout');
    })->name('checkout');
    Route::get('/profil', function () {
        return view('profil');
    })->name('profil');
});
