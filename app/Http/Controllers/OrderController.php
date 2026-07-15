<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(Order::with('items')->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric',
            'subtotal_amount' => 'numeric',
            'discount_amount' => 'numeric',
            'tax_amount' => 'numeric',
            'total_amount' => 'required|numeric',
            'payment_method' => 'string'
        ]);

        $order = Order::create([
            'subtotal_amount' => $validated['subtotal_amount'] ?? $validated['total_amount'],
            'discount_amount' => $validated['discount_amount'] ?? 0,
            'tax_amount' => $validated['tax_amount'] ?? 0,
            'total_amount' => $validated['total_amount'],
            'payment_method' => $validated['payment_method'] ?? 'cash'
        ]);

        foreach ($validated['items'] as $item) {
            $order->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);

            // Reduce stock
            $product = \App\Models\Product::find($item['product_id']);
            if ($product) {
                $product->decrement('stock_quantity', $item['quantity']);
                
                \App\Models\InventoryMovement::create([
                    'product_id' => $product->id,
                    'type' => 'OUT',
                    'quantity' => -$item['quantity'],
                    'reason' => 'Sale (Order #' . $order->id . ')'
                ]);
            }
        }

        return response()->json($order->load('items'), 201);
    }
}
