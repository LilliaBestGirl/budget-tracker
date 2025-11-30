<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [TransactionController::class, 'index']);

Route::get('/archive', function() {
    return view('pages.archive');
});

Route::get('/login', function () {
    return view('pages.login');
});

Route::get('/register', function () {
    return view('pages.register');
});

Route::get('/onboarding', function () {
    return view('pages.onboarding');
});