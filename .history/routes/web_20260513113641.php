<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/', [AuthController::class, 'showRegister'])->name('register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth');

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/keranjang', function () {
    return view('keranjang');
})->name('keranjang');

Route::get('/detail', function () {
    return view('detail');
})->name('detail');

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

Route::get('/profil', function () {
    return view('profil');
})->name('profil');
