<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.dashboard');
});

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

// Route::get('/dashboard/archive', function () {
//     return view('pages.archive');
// });