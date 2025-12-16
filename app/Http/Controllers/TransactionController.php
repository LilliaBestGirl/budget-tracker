<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::find(1);
        // $transactions = $user->transactions()
        //                      ->latest()
        //                      ->paginate(5);

        $transactions = $user->transactions()
                             ->whereMonth('created_at', now()->month)
                             ->latest()
                             ->paginate(5);

        $expenseTotal = $transactions->where('transaction_type', 'Expense')->sum('amount');
        $incomeTotal = $transactions->where('transaction_type', 'Income')->sum('amount');
        $netFlow = $incomeTotal - $expenseTotal;

        $previousMonth = now()->subMonth();

        return view('pages.dashboard', [
            'transactions' => $transactions,
            'expenseTotal' => $expenseTotal,
            'incomeTotal' => $incomeTotal,
            'netFlow' => $netFlow,
            'previousMonth' => $previousMonth->month,
            'previousYear' => $previousMonth->year
        ]);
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
}
