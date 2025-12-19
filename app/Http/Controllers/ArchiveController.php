<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TransactionService;

class ArchiveController extends Controller
{
    protected TransactionService $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function getTransactions($year, $month)
    {
        $user = auth()->user();

        $date = ($year && $month) 
        ? now()->setYear((int)$year)->setMonth((int)$month)
        : now()->subMonth();

        $initialYear = $date->year;
        $initialMonth = $date->month;

        $transactions = $user->transactions()
                             ->whereYear('created_at', $initialYear)
                             ->whereMonth('created_at', $initialMonth)
                             ->latest()
                             ->paginate(5);

        $expenseTotals = $this->transactionService->getExpenseTotals($initialYear, $initialMonth, 1);

        return view('pages.archive', [
            'transactions' => $transactions,
            'expenseTotals' => $expenseTotals,
            'grandTotal' => $expenseTotals->sum('total_amount') ?? 0,
            'year' => $year,
            'month' => $month
        ]);
    }
}
