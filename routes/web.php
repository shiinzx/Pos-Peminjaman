<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

// halaman login
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');

// proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// logout (pakai GET biar sesuai layout lu sekarang)
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // dashboard
    Route::get('/', [TransactionController::class, 'dashboard'])->name('dashboard');

    // CRUD
    Route::resource('items', ItemController::class);
    Route::resource('borrowers', BorrowerController::class);
    Route::resource('transactions', TransactionController::class);

    // return barang
    Route::post('/return/{id}', [TransactionController::class, 'return'])->name('transactions.return');
});