<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;

class TransactionService
{
    public function getTransactions($year, $month, $user)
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

    public function getHistory($year, $month, $user)
    {   
        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth = $startOfMonth->copy()->endOfMonth()->endOfDay();

        $transactions = Transaction::where('user_id', $user)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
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
            ->map(fn($item) => [$item['date'], $item['amount']])
            ->values()
            ->all();

        $expenseData = $data
            ->where('type', 'Expense')    
            ->map(fn($item) => [$item['date'], $item['amount']])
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

    public function getBreakdown($year, $month, $user)
    {
        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth = $startOfMonth->copy()->endOfMonth()->endOfDay();

        $transactions = Transaction::select('category', DB::raw('SUM(amount) as total_amount'))
            ->where('user_id', $user)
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
}