<?php

namespace App\Http\Controllers;

use App\Models\AccountingTransaction;
use Illuminate\Http\Request;

class AccountingTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\AccountingTransaction::orderBy('date', 'desc')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:INCOME,EXPENSE',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'date' => 'required|date'
        ]);

        $transaction = \App\Models\AccountingTransaction::create($validated);
        return response()->json($transaction, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(AccountingTransaction $accountingTransaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AccountingTransaction $accountingTransaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AccountingTransaction $accountingTransaction)
    {
        //
    }
}
