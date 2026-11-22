<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;

class CashierDashboardController extends Controller
{
    public function index()
    {
        $todayTransactions = Sale::where('user_id', auth()->id())
            ->whereDate('sale_date', today())
            ->count();

        $todayRevenue = Sale::where('user_id', auth()->id())
            ->whereDate('sale_date', today())
            ->sum('total');

        $totalTransactions = Sale::where('user_id', auth()->id())
            ->count();

        $availableProducts = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->count();

        $recentSales = Sale::where('user_id', auth()->id())
            ->latest('sale_date')
            ->limit(5)
            ->get();

        return view('kasir.dashboard', compact(
            'todayTransactions',
            'todayRevenue',
            'totalTransactions',
            'availableProducts',
            'recentSales'
        ));
    }
}