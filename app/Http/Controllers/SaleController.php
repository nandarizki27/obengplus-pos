<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
{
    $query = Sale::with('user');

    if (auth()->user()->role === 'kasir') {
        $query->where('user_id', auth()->id());
    }

    $sales = $query->latest('sale_date')->paginate(10);

    $view = auth()->user()->role === 'kasir'
        ? 'kasir.sales.index'
        : 'admin.sales.index';

    return view($view, compact('sales'));
}

    public function create()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('admin.sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'distinct', 'exists:products,id'],
            'quantity' => ['required', 'array'],
            'quantity.*' => ['required', 'integer', 'min:1'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,transfer,qris'],
            'notes' => ['nullable', 'string'],
            'customer_name' => ['nullable', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\s\-]*$/'],
            'discount' => ['nullable', 'numeric', 'min:0'],
        ]);

        if (count($validated['product_id']) !== count($validated['quantity'])) {
            throw ValidationException::withMessages([
                'product_id' => 'Data produk penjualan tidak lengkap.',
            ]);
        }

        $sale = DB::transaction(function () use ($validated, $request) {
            $items = [];
            $total = 0;

            foreach ($validated['product_id'] as $index => $productId) {
                $product = Product::whereKey($productId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $validated['quantity'][$index];

                if (!$product->is_active) {
                    throw ValidationException::withMessages([
                        'product_id' => 'Produk ' . $product->name . ' sedang tidak aktif.',
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok ' . $product->name . ' tidak mencukupi. Stok tersedia: ' . $product->stock,
                    ]);
                }

                $unitPrice = (float) $product->selling_price;
                $unitCost = (float) $product->purchase_price;
                $subtotal = $unitPrice * $quantity;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'unit_cost' => $unitCost,
                    'subtotal' => $subtotal,
                ];

                $total += $subtotal;
            }

            $discount = (float) ($validated['discount'] ?? 0);

            if ($discount > $total) {
                throw ValidationException::withMessages([
                    'discount' => 'Diskon tidak boleh melebihi total belanja.',
                ]);
            }

            $total -= $discount;

            $paidAmount = (float) $validated['paid_amount'];

            if ($paidAmount < $total) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Uang pembayaran masih kurang.',
                ]);
            }

            $sale = Sale::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'user_id' => $request->user()->id,
                'total' => $total,
                'paid_amount' => $paidAmount,
                'change_amount' => $paidAmount - $total,
                'payment_method' => $validated['payment_method'],
                'sale_date' => now(),
                'notes' => $validated['notes'] ?? null,
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'discount' => $discount,
            ]);

            foreach ($items as $item) {
                $sale->items()->create($item);

                Product::whereKey($item['product_id'])
                    ->decrement('stock', $item['quantity']);
            }

            return $sale;
        });

        $destination = auth()->user()->role === 'kasir'
            ? 'kasir.sales.show'
            : 'admin.sales.show';

        return redirect()
            ->route($destination, $sale)
            ->with('success', 'Transaksi penjualan berhasil disimpan.');
    }

    public function show(Sale $sale)
{
    if (
        auth()->user()->role === 'kasir' &&
        $sale->user_id !== auth()->id()
    ) {
        abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
    }

    $sale->load(['user', 'items.product']);

    $view = auth()->user()->role === 'kasir'
        ? 'kasir.sales.show'
        : 'admin.sales.show';

    return view($view, compact('sale'));
}
}
