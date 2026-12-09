<?php

namespace App\Http\Controllers;

use App\Models\SaleItem;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));

        return redirect()->route('admin.services.index')
            ->with('success', 'Jasa berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));

        return redirect()->route('admin.services.index')
            ->with('success', 'Jasa berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if (SaleItem::where('service_id', $service->id)->exists()) {
            return redirect()->route('admin.services.index')
                ->with('error', 'Jasa sudah pernah dipakai pada transaksi, nonaktifkan saja agar riwayat tetap utuh.');
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Jasa berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        // input rupiah memakai titik ribuan, dibersihkan dahulu
        $request->merge(['price' => preg_replace('/[^\d]/', '', (string) $request->input('price'))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
