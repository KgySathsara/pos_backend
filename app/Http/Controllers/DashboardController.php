<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getStats()
    {
        $totalSales = \App\Models\Order::sum('total_amount');
        $totalOrders = \App\Models\Order::count();
        $totalProducts = \App\Models\Product::count();
        $totalCustomers = \App\Models\Customer::count();

        // Last 7 days sales
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $sales = \App\Models\Order::whereDate('created_at', $date)->sum('total_amount');
            $chartData[] = [
                'name' => now()->subDays($i)->format('M d'),
                'sales' => (float) $sales
            ];
        }

        $recentTransactions = \App\Models\Order::with('items.product')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'stats' => [
                'totalSales' => $totalSales,
                'totalOrders' => $totalOrders,
                'totalProducts' => $totalProducts,
                'totalCustomers' => $totalCustomers
            ],
            'chartData' => $chartData,
            'recentTransactions' => $recentTransactions
        ]);
    }
}
