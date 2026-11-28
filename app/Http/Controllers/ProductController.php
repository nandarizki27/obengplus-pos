<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:100'],
            'compatible_vehicle' => ['nullable', 'string', 'max:150'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('products', 'public');
    }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)
            ->orWhere('id', $product->category_id)
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    
    public function update(Request $request, Product $product)
{
    $validated = $request->validate([
        'category_id' => ['required', 'exists:categories,id'],
        'sku' => [
            'required',
            'string',
            'max:50',
            Rule::unique('products', 'sku')->ignore($product->id),
        ],
        'name' => ['required', 'string', 'max:150'],
        'brand' => ['nullable', 'string', 'max:100'],
        'compatible_vehicle' => ['nullable', 'string', 'max:150'],
        'purchase_price' => ['required', 'numeric', 'min:0'],
        'selling_price' => ['required', 'numeric', 'min:0'],
        'stock' => ['required', 'integer', 'min:0'],
        'minimum_stock' => ['required', 'integer', 'min:0'],
        'description' => ['nullable', 'string'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'is_active' => ['required', 'boolean'],
    ]);

    if ($request->hasFile('image')) {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $validated['image'] = $request->file('image')->store('products', 'public');
    }

    $product->update($validated);

    return redirect()->route('admin.products.index')
        ->with('success', 'Produk berhasil diperbarui.');
}


    public function destroy(Product $product)
{
    // Produk yang sudah punya data historis tidak boleh dihapus (data tidak ikut terhapus).
    $usedIn = [];

    if ($product->saleItems()->exists()) {
        $usedIn[] = 'transaksi penjualan';
    }

    if ($product->purchaseItems()->exists()) {
        $usedIn[] = 'transaksi pembelian';
    }

    if ($product->stockMovements()->exists()) {
        $usedIn[] = 'riwayat stok';
    }

    if ($usedIn !== []) {
        return redirect()->route('admin.products.index')
            ->with('error', 'Produk "' . $product->name . '" tidak dapat dihapus karena sudah tercatat di '
                . implode(', ', $usedIn)
                . '. Jika produk tidak dijual lagi, nonaktifkan produk melalui menu Edit.');
    }

    $imagePath = $product->image;

    try {
        $product->delete();
    } catch (QueryException $e) {
        // Cadangan bila ada relasi lain yang menahan penghapusan: data & gambar tetap aman.
        report($e);

        return redirect()->route('admin.products.index')
            ->with('error', 'Produk "' . $product->name . '" tidak dapat dihapus karena masih terhubung dengan data lain. Tidak ada data yang diubah.');
    }

    // File gambar baru dihapus setelah data produk benar-benar terhapus dari database.
    if ($imagePath) {
        Storage::disk('public')->delete($imagePath);
    }

    return redirect()->route('admin.products.index')
        ->with('success', 'Produk berhasil dihapus.');
}


public function barcode(Product $product)
{
    return view('admin.products.barcode', compact('product'));
}


}
