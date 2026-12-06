@extends('adminlte::page')

@section('title', 'Persediaan Barang')

@section('content_header')
    <h1>Persediaan Barang</h1>
    <p class="text-muted">Pantau kondisi stok produk RAHAYU GEMILANG SEJAHTERA.</p>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--info">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-boxes"></i></span>
                <div>
                    <span class="ob-stat-label">Total Jenis Produk Aktif</span>
                    <strong class="ob-stat-value">{{ number_format($totalProducts) }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--gold">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-boxes"></i></span>
                <div>
                    <span class="ob-stat-label">Total Unit Persediaan</span>
                    <strong class="ob-stat-value">{{ number_format($totalStock) }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--warn">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-exclamation-triangle"></i></span>
                <div>
                    <span class="ob-stat-label">Produk Stok Menipis</span>
                    <strong class="ob-stat-value">{{ number_format($lowStockCount) }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--danger">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-x-circle"></i></span>
                <div>
                    <span class="ob-stat-label">Produk Stok Habis</span>
                    <strong class="ob-stat-value">{{ number_format($emptyStockCount) }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Persediaan Produk</h3>
        <div class="card-tools">
            <a href="{{ route('admin.stocks.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Penyesuaian Stok
            </a>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.stocks.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-5 mb-2">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama produk, SKU, atau merek..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-4 mb-2">
                    <select name="stock_status" class="form-select">
                        <option value="">Semua Kondisi Stok</option>
                        <option value="safe" {{ request('stock_status') == 'safe' ? 'selected' : '' }}>
                            Stok Aman
                        </option>
                        <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>
                            Stok Menipis
                        </option>
                        <option value="empty" {{ request('stock_status') == 'empty' ? 'selected' : '' }}>
                            Stok Habis
                        </option>
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('admin.stocks.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Minimal Stok</th>
                        <th>Harga Modal</th>
                        <th>Harga Jual</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>
                                <strong>{{ $product->stock }}</strong>
                            </td>
                            <td>{{ $product->minimum_stock }}</td>
                            <td>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                            <td>
                                @if($product->stock <= 0)
                                    <span class="badge text-bg-danger">Habis</span>
                                @elseif($product->stock <= $product->minimum_stock)
                                    <span class="badge text-bg-warning">Menipis</span>
                                @else
                                    <span class="badge text-bg-success">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Tidak ada produk ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links() }}
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">10 Riwayat Pergerakan Stok Terbaru</h3>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Stok Sebelum</th>
                    <th>Stok Sesudah</th>
                    <th>Sumber</th>
                    <th>Pengguna</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentMovements as $movement)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->product->name }}</td>
                        <td>
                            @if($movement->type === 'masuk')
                                <span class="badge text-bg-success">Masuk</span>
                            @else
                                <span class="badge text-bg-danger">Keluar</span>
                            @endif
                        </td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->stock_before }}</td>
                        <td>{{ $movement->stock_after }}</td>
                        <td>{{ $movement->source ?? '-' }}</td>
                        <td>{{ $movement->user->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            Belum ada riwayat pergerakan stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop