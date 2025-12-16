<?php

use App\Http\Controllers\ArchiveApiController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\TransactionApiController;
use Illuminate\Support\Facades\Route;

Route::get('/transactions', [TransactionApiController::class, 'monthlyTransactions']);
Route::get('/expense-breakdown', [TransactionApiController::class, 'monthlyExpenseBreakdown']);

Route::get('/archive/data/{year}/{month}', [ArchiveApiController::class, 'getData']);