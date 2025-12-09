<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArchiveApiController extends Controller
{
    protected TransactionService $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function getData(Request $request, $year, $month)
    {
        $user = 1; // change to Auth::user() once authentication is implemented

        $transactions = $this->getArchivedTransactions($year, $month, $user);
        $history = $this->getArchivedHistory($year, $month, $user);
        $expenseBreakdown = $this->getArchivedExpenseBreakdown($year, $month, $user);

        return response()->json([
            'transactions' => $transactions,
            'history' => $history,
            'expenseBreakdown' => $expenseBreakdown,
        ]);
    }

    private function getArchivedTransactions($year, $month, $user)
    {
        // $user = Auth::user();

        // return $user->transactions()
        //             ->whereMonth('created_at', $month)
        //             ->whereYear('created_at', $year)
        //             ->get();

        return Transaction::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->latest()
            ->get();
    }

    private function getArchivedHistory($year, $month, $user)
    {
        return $this->transactionService->getHistory($year, $month, $user)->original;
    }

    private function getArchivedExpenseBreakdown($year, $month, $user)
    {
        return $this->transactionService->getBreakdown($year, $month, $user)->original;
    }
}
