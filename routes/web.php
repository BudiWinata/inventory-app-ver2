<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Register routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/items/cetak', [ItemController::class, 'cetak'])->name('items.cetak');

//

Route::middleware(['auth'])->group(function () {
    Route::put('/account/update', [AccountController::class, 'update'])->name('account.update');
});



// Protected routes, hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {
    Route::get('/', [ItemController::class, 'dashboard'])->name('dashboard');
    Route::resource('items', ItemController::class);

    // Tambahkan route cetak
    Route::get('/items/cetak', [ItemController::class, 'cetak'])->name('items.cetak');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect()->route('login');
    })->name('logout');
});

