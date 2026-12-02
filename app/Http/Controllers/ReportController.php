<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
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

        $salesChart = $this->salesChart($request);

        return view('admin.reports.index', compact(
            'salesChart',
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

    /**
     * Data grafik penjualan: batang = jumlah item terjual, garis = omzet.
     * mode=bulan -> 12 bulan pada satu tahun; mode=hari -> tiap hari pada satu bulan.
     */
    private function salesChart(Request $request): array
    {
        $mode = $request->query('mode') === 'hari' ? 'hari' : 'bulan';

        $year = (int) $request->query('year', now()->year);
        $year = ($year >= 2000 && $year <= 2100) ? $year : now()->year;

        try {
            $month = Carbon::createFromFormat('!Y-m', (string) $request->query('month', now()->format('Y-m')));
        } catch (\Throwable $e) {
            $month = now()->startOfMonth();
        }

        if ($mode === 'bulan') {
            $from = Carbon::create($year, 1, 1)->startOfDay();
            $to = Carbon::create($year, 12, 31)->endOfDay();
            $keys = range(1, 12);
            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $bucket = fn ($date) => (int) $date->format('n');
        } else {
            $from = $month->copy()->startOfMonth();
            $to = $month->copy()->endOfMonth();
            $keys = range(1, $from->daysInMonth);
            $labels = array_map('strval', $keys);
            $bucket = fn ($date) => (int) $date->format('j');
        }

        $revenue = array_fill_keys($keys, 0.0);
        $quantity = array_fill_keys($keys, 0);

        Sale::whereBetween('sale_date', [$from, $to])
            ->get(['sale_date', 'total'])
            ->each(function ($sale) use (&$revenue, $bucket) {
                $revenue[$bucket($sale->sale_date)] += (float) $sale->total;
            });

        DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->whereBetween('sales.sale_date', [$from, $to])
            ->get(['sales.sale_date', 'sale_items.quantity'])
            ->each(function ($row) use (&$quantity, $bucket) {
                $quantity[$bucket(Carbon::parse($row->sale_date))] += (int) $row->quantity;
            });

        $firstYear = Sale::min('sale_date');
        $startYear = $firstYear ? min((int) Carbon::parse($firstYear)->year, now()->year) : now()->year;

        return [
            'mode' => $mode,
            'year' => $year,
            'month' => $month->format('Y-m'),
            'years' => range(now()->year, $startYear),
            'title' => $mode === 'bulan'
                ? 'Tahun ' . $year
                : $month->locale('id')->translatedFormat('F Y'),
            'labels' => $labels,
            'quantity' => array_values($quantity),
            'revenue' => array_values($revenue),
            'totalQuantity' => array_sum($quantity),
            'totalRevenue' => array_sum($revenue),
        ];
    }
}
