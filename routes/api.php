<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/transactions', [TransactionController::class, 'monthlyTransactions']);
Route::get('/expense-breakdown', [TransactionController::class, 'monthlyExpenseBreakdown']);