<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Service;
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

        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('admin.sales.create', compact('products', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_type' => ['required', 'array', 'min:1'],
            'item_type.*' => ['required', 'in:product,service'],
            'item_id' => ['required', 'array'],
            'item_id.*' => ['required', 'integer'],
            'quantity' => ['required', 'array'],
            'quantity.*' => ['required', 'integer', 'min:1'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,transfer,qris'],
            'notes' => ['nullable', 'string'],
            'customer_name' => ['nullable', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\s\-]*$/'],
            'discount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $count = count($validated['item_type']);

        if ($count !== count($validated['item_id']) || $count !== count($validated['quantity'])) {
            throw ValidationException::withMessages([
                'item_id' => 'Data item penjualan tidak lengkap.',
            ]);
        }

        $keys = collect($validated['item_type'])
            ->map(fn ($type, $i) => $type . ':' . $validated['item_id'][$i]);

        if ($keys->count() !== $keys->unique()->count()) {
            throw ValidationException::withMessages([
                'item_id' => 'Item yang sama tidak boleh dimasukkan dua kali.',
            ]);
        }

        $sale = DB::transaction(function () use ($validated, $request) {
            $items = [];
            $total = 0;

            foreach ($validated['item_type'] as $index => $type) {
                $itemId = (int) $validated['item_id'][$index];
                $quantity = (int) $validated['quantity'][$index];

                if ($type === 'service') {
                    $service = Service::whereKey($itemId)->first();

                    if (!$service || !$service->is_active) {
                        throw ValidationException::withMessages([
                            'item_id' => 'Jasa tidak ditemukan atau sedang tidak aktif.',
                        ]);
                    }

                    $unitPrice = (float) $service->price;
                    $subtotal = $unitPrice * $quantity;

                    $items[] = [
                        'product_id' => null,
                        'service_id' => $service->id,
                        'item_name' => $service->name,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'unit_cost' => 0,
                        'subtotal' => $subtotal,
                    ];

                    $total += $subtotal;
                    continue;
                }

                $product = Product::whereKey($itemId)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'item_id' => 'Produk tidak ditemukan.',
                    ]);
                }

                if (!$product->is_active) {
                    throw ValidationException::withMessages([
                        'item_id' => 'Produk ' . $product->name . ' sedang tidak aktif.',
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
                    'service_id' => null,
                    'item_name' => $product->name,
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

                if ($item['product_id']) {
                    Product::whereKey($item['product_id'])
                        ->decrement('stock', $item['quantity']);
                }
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

    $sale->load(['user', 'items.product', 'items.service']);

    $view = auth()->user()->role === 'kasir'
        ? 'kasir.sales.show'
        : 'admin.sales.show';

    return view($view, compact('sale'));
}
}
