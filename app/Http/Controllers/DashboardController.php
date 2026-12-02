<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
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

        $salesChart = $this->salesChart($request);

        return view('admin.dashboard', compact(
            'salesChart',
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
