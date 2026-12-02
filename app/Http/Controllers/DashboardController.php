<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $todayRevenue = Sale::whereDate('sale_date', $today)->sum('total');

        $todayTransactions = Sale::whereDate('sale_date', $today)->count();

        $totalProducts = Product::where('is_active', true)->count();

        $lowStockCount = Product::where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->count();

        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentSales = Sale::with('user')
            ->latest('sale_date')
            ->limit(5)
            ->get();

        $startDate = now()->subDays(6)->startOfDay();

        $salesData = Sale::whereBetween('sale_date', [$startDate, now()])
            ->get(['sale_date', 'total'])
            ->groupBy(fn ($sale) => $sale->sale_date->format('Y-m-d'));

        $chartLabels = [];
        $chartValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');

            $chartLabels[] = $date->translatedFormat('D, d M');
            $chartValues[] = (float) ($salesData->get($key)?->sum('total') ?? 0);
        }

        return view('admin.dashboard', compact(
            'todayRevenue',
            'todayTransactions',
            'totalProducts',
            'lowStockCount',
            'lowStockProducts',
            'recentSales',
            'chartLabels',
            'chartValues'
        ));
    }
}
