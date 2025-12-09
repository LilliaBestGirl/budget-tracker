<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\TransactionService;
use App\Models\Transaction;

class TransactionApiController extends Controller
{
    protected TransaCtionService $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function monthlyTransactions(Request $request)
    {
        $user = 1; // change to Auth::user() once authentication is implemented
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        return $this->transactionService->getHistory($currentYear, $currentMonth, $user);
    }

    public function monthlyExpenseBreakdown(Request $request)
    {
        $user = 1; // change to Auth::user() once authentication is implemented
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        return $this->transactionService->getBreakdown($currentYear, $currentMonth, $user);
    }
}
