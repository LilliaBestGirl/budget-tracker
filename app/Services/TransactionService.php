<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\User;

class TransactionService
{
    public function getHistory($year, $month, $userId)
    {   
        $user = User::find($userId);

        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth = $startOfMonth->copy()->endOfMonth()->endOfDay();

        $transactions = $user->transactions()
                             ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                             ->oldest()
                             ->get();

        $data = $transactions
            ->groupBy('transaction_type')
            ->map(function ($transactionsType, $type) {

                $dailyTotals = $transactionsType
                    ->groupBy(function ($transaction) {
                        return Carbon::parse($transaction->created_at)->format('Y-m-d');
                    })
                    ->map(fn($transactions, $date) => [
                        'date' => $date,
                        'amount' => $transactions->sum('amount'),
                        'type' => $type,
                    ]);

                return $dailyTotals->values();
            })
            ->flatten(1);

        $incomeData = $data
            ->where('type', 'Income')
            ->map(fn($item) => [$item['date'], round($item['amount'], 2)])
            ->values()
            ->all();

        $expenseData = $data
            ->where('type', 'Expense')    
            ->map(fn($item) => [$item['date'], round($item['amount'], 2)])
            ->values()
            ->all();

        $series = [
            [
                'name' => 'Income',
                'data' => $incomeData,
            ],
            [
                'name' => 'Expense',
                'data' => $expenseData,
            ],
        ];

        return response()->json([
            'series' => $series,
            'startOfMonth' => $startOfMonth,
            'endOfMonth' => $endOfMonth,
        ]);
    }

    public function getBreakdown($year, $month, $userId)
    {
        $user = User::find($userId);

        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth = $startOfMonth->copy()->endOfMonth()->endOfDay();

        $transactions = $user->transactions()
                             ->select('category', DB::raw('SUM(amount) as total_amount'))
                             ->where('transaction_type', 'Expense')
                             ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                             ->groupBy('category')
                             ->get();

        $chartData = [
            'series' => $transactions->pluck('total_amount')->all(),
            'categories' => $transactions->pluck('category')->all(),
        ];

        return response()->json($chartData);
    }

    public function getExpenseTotals($year, $month, $userId) {
        $user = User::find($userId);

        return $user->transactions()
                     ->select('category', DB::raw('SUM(amount) as total_amount'))
                     ->where('transaction_type', 'Expense')
                     ->whereMonth('created_at', $month)
                     ->whereYear('created_at', $year)
                     ->groupBy('category')
                     ->get();
    }
}