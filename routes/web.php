<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TransactionController::class, 'index']);

Route::post('/transaction', [TransactionController::class, 'store']);

Route::get('/archive/{year}/{month}', [ArchiveController::class, 'getTransactions']);

Route::get('/login', function () {
    return view('pages.login');
});

Route::get('/register', function () {
    return view('pages.register');
});

Route::get('/onboarding', function () {
    return view('pages.onboarding');
});