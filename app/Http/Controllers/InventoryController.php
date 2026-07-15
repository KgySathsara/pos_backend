<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\InventoryMovement::with('product')->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:IN,OUT,ADJUST',
            'quantity' => 'required|integer',
            'reason' => 'nullable|string'
        ]);

        $product = \App\Models\Product::find($validated['product_id']);
        
        $movement = \App\Models\InventoryMovement::create($validated);
        
        // Update product stock
        $product->increment('stock_quantity', $validated['quantity']);

        return response()->json($movement->load('product'), 201);
    }
}
