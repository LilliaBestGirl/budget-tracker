<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ArchiveApiController;
use App\Http\Controllers\TransactionApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'pages.login')->name('login');
    Route::post('/login', Login::class);

    Route::view('/register', 'pages.register')->name('register');
    Route::post('/register', Register::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/', [TransactionController::class, 'index'])->name('dashboard');
    
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');
    Route::get('/transaction/{transaction}/edit', [TransactionController::class, 'edit'])->name('transaction.edit');
    Route::put('/transaction/{transaction}', [TransactionController::class, 'update'])->name('transaction.update');
    Route::delete('/transaction/{transaction}', [TransactionController::class, 'destroy'])->name('transaction.destroy');
    
    Route::get('/archive/{year}/{month}', [ArchiveController::class, 'getTransactions'])->name('archive');
    
    Route::post('/logout', Logout::class);
    
    Route::get('/preferences/{preference}', [PreferenceController::class, 'edit'])->name('preferences.edit');
    Route::put('/preferences/{preference}', [PreferenceController::class, 'update'])->name('preferences.update');
    
    // API Routes
    Route::prefix('api')->group(function () {
        Route::get('/transactions', [TransactionApiController::class, 'monthlyTransactions'])->name('transactions');
        Route::get('/expense-breakdown', [TransactionApiController::class, 'monthlyExpenseBreakdown'])->name('expenses');
        Route::get('/archive/data/{year}/{month}', [ArchiveApiController::class, 'getData'])->name('archive.data');
    });
});
