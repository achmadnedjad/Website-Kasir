<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with('cashier')
            ->when(request('search'), fn ($query, $search) => $query->where('invoice_number', 'like', "%{$search}%"))
            ->latest('transaction_date')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['cashier', 'details.product']);

        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Transaction $transaction): View
    {
        $transaction->load(['cashier', 'details']);

        return view('transactions.receipt', compact('transaction'));
    }
}
