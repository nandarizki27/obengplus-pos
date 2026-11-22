<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->whereColumn('stock', '<=', 'minimum_stock');
            } elseif ($request->stock_status === 'safe') {
                $query->whereColumn('stock', '>', 'minimum_stock');
            } elseif ($request->stock_status === 'empty') {
                $query->where('stock', 0);
            }
        }

        $products = $query->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalProducts = Product::where('is_active', true)->count();

        $totalStock = Product::where('is_active', true)->sum('stock');

        $lowStockCount = Product::where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->count();

        $emptyStockCount = Product::where('is_active', true)
            ->where('stock', 0)
            ->count();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.stocks.index', compact(
            'products',
            'totalProducts',
            'totalStock',
            'lowStockCount',
            'emptyStockCount',
            'recentMovements'
        ));
    }
    public function create()
{
    $products = Product::orderBy('name')->get();

    return view('admin.stocks.create', compact('products'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'product_id' => ['required', 'exists:products,id'],
        'type' => ['required', 'in:masuk,keluar'],
        'quantity' => ['required', 'integer', 'min:1'],
        'notes' => ['required', 'string', 'max:1000'],
    ]);

    DB::transaction(function () use ($validated) {
        $product = Product::whereKey($validated['product_id'])
            ->lockForUpdate()
            ->firstOrFail();

        $stockBefore = (int) $product->stock;
        $quantity = (int) $validated['quantity'];

        if ($validated['type'] === 'keluar' && $stockBefore < $quantity) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'quantity' => 'Stok tidak mencukupi. Stok tersedia: ' . $stockBefore,
            ]);
        }

        $stockAfter = $validated['type'] === 'masuk'
            ? $stockBefore + $quantity
            : $stockBefore - $quantity;

        $product->stock = $stockAfter;
        $product->save();

        StockMovement::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'source' => 'manual',
            'reference' => 'MAN-' . now()->format('YmdHis'),
            'notes' => $validated['notes'],
        ]);
    });

    return redirect()
        ->route('admin.stocks.index')
        ->with('success', 'Perubahan stok berhasil disimpan.');
}
}