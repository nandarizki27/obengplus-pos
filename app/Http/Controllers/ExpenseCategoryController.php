<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        $categories = ExpenseCategory::orderBy('name')->get();
        $usage = Expense::selectRaw('category, count(*) as total')->groupBy('category')->pluck('total', 'category');

        return view('admin.expense-categories.index', compact('categories', 'usage'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:expense_categories,name'],
        ]);

        ExpenseCategory::create(['name' => trim($data['name'])]);

        return back()->with('success', 'Kategori pengeluaran ditambahkan.');
    }

    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('expense_categories', 'name')->ignore($expenseCategory->id)],
        ]);

        $old = $expenseCategory->name;
        $new = trim($data['name']);

        $expenseCategory->update(['name' => $new]);
        // pengeluaran lama ikut berganti nama kategori
        Expense::where('category', $old)->update(['category' => $new]);

        return back()->with('success', 'Kategori pengeluaran diperbarui.');
    }

    public function destroy(ExpenseCategory $expenseCategory)
    {
        if (Expense::where('category', $expenseCategory->name)->exists()) {
            return back()->with('error', 'Kategori masih dipakai pada data pengeluaran, tidak dapat dihapus.');
        }

        $expenseCategory->delete();

        return back()->with('success', 'Kategori pengeluaran dihapus.');
    }
}
