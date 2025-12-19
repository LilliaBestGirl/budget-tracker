<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        $userTransactions = $user->transactions()
                                 ->whereMonth('created_at', now()->month)
                                 ->whereYear('created_at', now()->year)
                                 ->get();

        $transactions = $user->transactions()
                             ->with('user.preferences.currency')
                             ->whereMonth('created_at', now()->month)
                             ->whereYear('created_at', now()->year)
                             ->latest()
                             ->paginate(5);

        $expenseTotal = $userTransactions->where('transaction_type', 'Expense')->sum('amount');
        $userCurrencySymbol = $user->preferences->currency->symbol;
        $incomeTotal = $userTransactions->where('transaction_type', 'Income')->sum('amount');
        $netFlow = $incomeTotal - $expenseTotal;

        $previousMonth = now()->subMonth();

        $username = $user->name;
        $userSpendingLimit = $userCurrencySymbol . number_format($user->preferences->spending_limit, 2);
        $userCurrency = "{$user->preferences->currency->name} - {$userCurrencySymbol}";

        return view('pages.dashboard', [
            'transactions' => $transactions,
            'expenseTotal' => $userCurrencySymbol . number_format($expenseTotal, 2),
            'incomeTotal' => $userCurrencySymbol . number_format($incomeTotal, 2),
            'netFlow' => $userCurrencySymbol . number_format($netFlow, 2),
            'previousMonth' => $previousMonth->month,
            'previousYear' => $previousMonth->year,

            'username' => $username,
            'userSpendingLimit' => $userSpendingLimit,
            'userCurrency' => $userCurrency,
            'userCurrencySymbol' => $userCurrencySymbol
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
        $validated = $request->validate([
            'name' => 'required|max:50',
            'amount' => 'required|numeric|min:0.1',
            'transaction_type' => 'required|in:Expense,Income',
            'category' => 'required_if:transaction_type,Expense|nullable|max:25',
            'note' => 'nullable|max:150',
        ]);

        auth()->user()->transactions()->create($validated);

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
        $this->authorize('view', $transaction);
        return view('pages.edit-form', compact('transaction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $this->authorize('update', $transaction);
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

        auth()->user()->transactions()->where('id', $transaction->id)->update($validated);

        return redirect('/')->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $this->authorize('delete', $transaction);
        auth()->user()->transactions()->where('id', $transaction->id)->delete();
        
        return redirect('/')->with('success', 'Transaction deleted successfully.'); 
    }
}
