<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Http\Resources\TransactionResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $user = Auth::user();
        // $transactions = $user->transactions()
        //                      ->latest()
        //                      ->paginate(5);

        $transactions = Transaction::latest()->paginate(5);

        return view('pages.dashboard', ['transactions' => $transactions]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }

    public function monthlyTransactions(Request $request)
    {
        $userId = 1;
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        $daysInMonth = Carbon::now()->daysInMonth();

        $transactions = Transaction::where('user_id', $userId)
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

    public function monthlyExpenseBreakdown(Request $request)
    {
        $userId = 1;
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $transactions = Transaction::select('category', DB::raw('SUM(amount) as total_amount'))
            ->where('user_id', $userId)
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
