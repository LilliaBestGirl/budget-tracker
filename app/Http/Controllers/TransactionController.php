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

        $userTransactions = $user->transactions()
                                 ->whereMonth('created_at', now()->month)
                                 ->whereYear('created_at', now()->year)
                                 ->get();

        $transactions = $user->transactions()
                             ->whereMonth('created_at', now()->month)
                             ->whereYear('created_at', now()->year)
                             ->latest()
                             ->paginate(5);

        $expenseTotal = $userTransactions->where('transaction_type', 'Expense')->sum('amount');
        $incomeTotal = $userTransactions->where('transaction_type', 'Income')->sum('amount');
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
        $user = User::find(1);

        $validated = $request->validate([
            'name' => 'required|max:50',
            'amount' => 'required|numeric|min:0.1',
            'transaction_type' => 'required|in:Expense,Income',
            'category' => 'required_if:transaction_type,Expense|nullable|max:25',
            'note' => 'nullable|max:150',
        ]);

        $user->transactions()->create($validated);

        return redirect('/')->with('success', 'Transaction created successfully.');  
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
        return view('pages.edit-form', compact('transaction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $user = User::find(1);

        $validated = $request->validate([
            'name' => 'required|max:50',
            'amount' => 'required|numeric|min:0.1',
            'transaction_type' => 'required|in:Expense,Income',
            'category' => 'required_if:transaction_type,Expense|nullable|max:25',
            'note' => 'nullable|max:150',
        ]);

        if ($validated['transaction_type'] == 'Income') {
            $validated['category'] = null;
        }

        $transaction->update($validated);

        return redirect('/')->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        
        return redirect('/')->with('success', 'Transaction deleted successfully.'); 
    }
}
