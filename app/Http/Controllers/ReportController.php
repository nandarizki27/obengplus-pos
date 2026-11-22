<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->toDateString();

        $baseQuery = Sale::whereBetween('sale_date', [
            $startDate . ' 00:00:00',
            $endDate . ' 23:59:59',
        ]);

        $totalRevenue = (clone $baseQuery)->sum('total');

        $totalTransactions = (clone $baseQuery)->count();

        $averageTransaction = $totalTransactions > 0
            ? $totalRevenue / $totalTransactions
            : 0;

        $paymentSummary = (clone $baseQuery)
            ->get(['payment_method', 'total'])
            ->groupBy('payment_method')
            ->map(fn ($items) => [
                'count' => $items->count(),
                'total' => $items->sum('total'),
            ]);

        $bestSellingProducts = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->whereBetween('sales.sale_date', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ])
            ->select(
                'products.name',
                DB::raw('SUM(sale_items.quantity) as total_quantity'),
                DB::raw('SUM(sale_items.subtotal) as total_sales')
            )
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        $sales = (clone $baseQuery)
            ->with('user')
            ->latest('sale_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalRevenue',
            'totalTransactions',
            'averageTransaction',
            'paymentSummary',
            'bestSellingProducts',
            'sales'
        ));
    }
}
