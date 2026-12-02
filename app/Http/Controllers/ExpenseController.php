<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with('user');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('expense_number', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->end_date);
        }

        $expenses = $query->latest('expense_date')
            ->paginate(15)
            ->withQueryString();

        $totalExpense = (clone $query)->sum('amount');

        $categories = ExpenseCategory::orderBy('name')->get();
        $categoryUsage = Expense::selectRaw('category, count(*) as total')
            ->groupBy('category')->pluck('total', 'category');

        return view('admin.expenses.index', compact(
            'expenses',
            'totalExpense',
            'categories',
            'categoryUsage'
        ));
    }

    public function create()
    {
        return view('admin.expenses.create', ['categories' => $this->categoryNames()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'new_category' => ['nullable', 'required_if:category,__new__', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,transfer,qris'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated = $this->resolveCategory($validated);
        $validated['user_id'] = Auth::id();
        $validated['expense_number'] = 'EXP-' . now()->format('YmdHis') . '-' . strtoupper(substr(uniqid(), -5));

        Expense::create($validated);

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function edit(Expense $expense)
    {
        return view('admin.expenses.edit', [
            'expense' => $expense,
            'categories' => $this->categoryNames($expense->category),
        ]);
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'new_category' => ['nullable', 'required_if:category,__new__', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,transfer,qris'],
            'notes' => ['nullable', 'string'],
        ]);

        $expense->update($this->resolveCategory($validated));

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }

    /** Daftar kategori dari tabel; kategori lama pada data yang belum terdaftar ikut ditampilkan. */
    private function categoryNames(?string $current = null)
    {
        return ExpenseCategory::orderBy('name')->pluck('name')
            ->when($current, fn ($c) => $c->push($current))
            ->unique()->values();
    }

    /** Pilihan "+ Tambah kategori baru" disimpan ke tabel kategori lalu dipakai. */
    private function resolveCategory(array $validated): array
    {
        if ($validated['category'] === '__new__') {
            $name = trim($validated['new_category']);
            $existing = ExpenseCategory::whereRaw('lower(name) = ?', [mb_strtolower($name)])->first();
            $validated['category'] = ($existing ?? ExpenseCategory::create(['name' => $name]))->name;
        }

        unset($validated['new_category']);

        return $validated;
    }
}
