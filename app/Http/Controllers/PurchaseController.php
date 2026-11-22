<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])
            ->latest()
            ->paginate(10);

        return view('admin.purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'distinct', 'exists:products,id'],
            'quantity' => ['required', 'array'],
            'quantity.*' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'array'],
            'unit_price.*' => ['required', 'numeric', 'min:0'],
        ]);

        if (
            count($validated['product_id']) !== count($validated['quantity']) ||
            count($validated['product_id']) !== count($validated['unit_price'])
        ) {
            throw ValidationException::withMessages([
                'product_id' => 'Data produk pembelian tidak lengkap.',
            ]);
        }

        DB::transaction(function () use ($validated, $request) {
            $purchase = Purchase::create([
                'purchase_number' => 'PB-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'supplier_id' => $validated['supplier_id'],
                'user_id' => $request->user()->id,
                'purchase_date' => $validated['purchase_date'],
                'total' => 0,
                'status' => 'draft',
                'notes' => $validated['notes'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['product_id'] as $index => $productId) {
                $quantity = (int) $validated['quantity'][$index];
                $unitPrice = (float) $validated['unit_price'][$index];
                $subtotal = $quantity * $unitPrice;

                $purchase->items()->create([
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $purchase->update(['total' => $total]);
        });

        return redirect()->route('admin.purchases.index')
            ->with('success', 'Pembelian berhasil disimpan sebagai draft.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'user', 'items.product']);

        return view('admin.purchases.show', compact('purchase'));
    }

    public function receive(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {
            $lockedPurchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPurchase->status !== 'draft') {
                throw ValidationException::withMessages([
                    'purchase' => 'Pembelian ini sudah dikonfirmasi sebelumnya.',
                ]);
            }

            $items = $lockedPurchase->items()->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'purchase' => 'Pembelian tidak memiliki detail produk.',
                ]);
            }

            foreach ($items as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $product->increment('stock', $item->quantity);

                $product->update([
                    'purchase_price' => $item->unit_price,
                ]);
            }

            $lockedPurchase->update([
                'status' => 'received',
                'received_at' => now(),
            ]);
        });

        return redirect()->route('admin.purchases.show', $purchase)
            ->with('success', 'Pembelian dikonfirmasi. Stok produk berhasil diperbarui.');
    }
}
