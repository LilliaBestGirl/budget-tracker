<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TransactionService;
use Illuminate\Http\Request;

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

        $transactionCount = $this->getArchivedTransactionCount($year, $month, $user);
        $history = $this->getArchivedHistory($year, $month, $user);
        $expenseBreakdown = $this->getArchivedExpenseBreakdown($year, $month, $user);

        return response()->json([
            'transactionCount' => $transactionCount,
            'history' => $history,
            'expenseBreakdown' => $expenseBreakdown,
        ]);
    }

    private function getArchivedTransactionCount($year, $month, $userId)
    {
        $user = User::find($userId);

        return $user->transactions()
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', $year)
                    ->count();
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
