<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfitReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? now()->startOfMonth()->toDateString();
        $endDate = $validated['end_date'] ?? now()->toDateString();

        $salesQuery = Sale::whereBetween('sale_date', [
            $startDate . ' 00:00:00',
            $endDate . ' 23:59:59',
        ]);

        $expenseQuery = Expense::whereBetween('expense_date', [
            $startDate,
            $endDate,
        ]);

        $totalRevenue = (clone $salesQuery)->sum('total');

        $totalTransactions = (clone $salesQuery)->count();

        $totalCost = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->whereBetween('sales.sale_date', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ])
            ->whereNotNull('sale_items.unit_cost')
            ->sum(DB::raw('sale_items.unit_cost * sale_items.quantity'));

        $salesWithoutCost = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->whereBetween('sales.sale_date', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ])
            ->whereNull('sale_items.unit_cost')
            ->count();

        $grossProfit = $totalRevenue - $totalCost;

        $totalExpense = (clone $expenseQuery)->sum('amount');

        $netProfit = $grossProfit - $totalExpense;

        $dailyReports = DB::table('sales')
            ->leftJoin('sale_items', 'sales.id', '=', 'sale_items.sale_id')
            ->whereBetween('sales.sale_date', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ])
            ->whereNotNull('sale_items.unit_cost')
            ->select(
                DB::raw('DATE(sales.sale_date) as report_date'),
                DB::raw('SUM(sale_items.subtotal) as revenue'),
                DB::raw('SUM(sale_items.unit_cost * sale_items.quantity) as cost')
            )
            ->groupBy(DB::raw('DATE(sales.sale_date)'))
            ->orderBy('report_date')
            ->get();

        return view('admin.profit-reports.index', compact(
            'startDate',
            'endDate',
            'totalRevenue',
            'totalTransactions',
            'totalCost',
            'salesWithoutCost',
            'grossProfit',
            'totalExpense',
            'netProfit',
            'dailyReports'
        ));
    }
}