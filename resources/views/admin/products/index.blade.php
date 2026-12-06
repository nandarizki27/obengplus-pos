@extends('adminlte::page')

@section('title', 'Data Produk')

@section('content_header')
    <h1>Data Produk</h1>
    <p class="text-muted">Kelola produk dan persediaan perusahaan RAHAYU GEMILANG SEJAHTERA</p>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Produk</h3>

            <div class="card-tools">
                <a href="{{ route('admin.products.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Produk
                </a>
            </div>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.products.index') }}"
                  method="GET"
                  class="mb-3">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama produk, SKU, atau merek..."
                           value="{{ request('search') }}">

                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('admin.products.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga Modal</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>{{ $products->firstItem() + $loop->index }}</td>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="ob-thumb">
                                    @else
                                        <span class="ob-thumb ob-thumb--empty" title="Belum ada foto">
                                            <i class="bi bi-image"></i>
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $product->sku }}</td>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $product->brand ?? '-' }}
                                    </small>
                                </td>
                                <td>{{ $product->category->name }}</td>
                                <td>Rp{{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($product->selling_price, 0, ',', '.') }}</td>
                                <td>
                                    @if($product->stock <= $product->minimum_stock)
                                        <span class="badge text-bg-danger">
                                            {{ $product->stock }}
                                        </span>
                                    @else
                                        <span class="badge text-bg-success">
                                            {{ $product->stock }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge text-bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash3"></i> Hapus
                                        </button>
                                    </form>
                                    
                                    <a href="{{ route('admin.products.barcode', $product) }}"
                                       class="btn btn-info btn-sm">
                                        <i class="bi bi-upc-scan"></i> Barcode
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">
                                    Belum ada produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $products->links() }}
        </div>
    </div>
@stop
