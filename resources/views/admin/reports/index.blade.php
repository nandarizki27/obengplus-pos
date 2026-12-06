
@extends('adminlte::page')

@section('title', 'Laporan Penjualan')

@section('content_header')
    <h1>Laporan Penjualan</h1>
    <p class="text-muted">Ringkasan dan riwayat penjualan RAHAYU GEMILANG SEJAHTERA.</p>
@stop

@section('content')
@include('admin.reports._sales_chart')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Filter Periode Laporan</h3>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.index') }}">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Tanggal Awal</label>
                        <input type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ $startDate }}"
                            required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Tanggal Akhir</label>
                        <input type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ $endDate }}"
                            required>
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-end mb-3">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search"></i> Tampilkan
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                        class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--success">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-cash-stack"></i></span>
                <div>
                    <span class="ob-stat-label">Total Omzet</span>
                    <strong class="ob-stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--info">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-cart3"></i></span>
                <div>
                    <span class="ob-stat-label">Total Transaksi</span>
                    <strong class="ob-stat-value">{{ $totalTransactions }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--gold">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-calculator"></i></span>
                <div>
                    <span class="ob-stat-label">Rata-rata Transaksi</span>
                    <strong class="ob-stat-value">Rp {{ number_format($averageTransaction, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--warn">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-box-seam"></i></span>
                <div>
                    <span class="ob-stat-label">Produk Terjual</span>
                    <strong class="ob-stat-value">{{ $bestSellingProducts->count() }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">10 Produk Terlaris</h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Terjual</th>
                            <th>Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bestSellingProducts as $product)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->total_quantity }}</td>
                                <td>
                                    Rp {{ number_format($product->total_sales, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada produk terjual pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Metode Pembayaran</h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Metode</th>
                            <th>Transaksi</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paymentSummary as $method => $summary)
                            <tr>
                                <td>{{ strtoupper($method) }}</td>
                                <td>{{ $summary['count'] }}</td>
                                <td>
                                    Rp {{ number_format($summary['total'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">
                                    Belum ada data pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Rincian Transaksi</h3>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td>{{ $loop->iteration + ($sales->currentPage() - 1) * $sales->perPage() }}</td>
                        <td>{{ $sale->invoice_number }}</td>
                        <td>{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td>
                            Rp {{ number_format($sale->total, 0, ',', '.') }}
                        </td>
                        <td>{{ strtoupper($sale->payment_method) }}</td>
                        <td>
                            <a href="{{ route('admin.sales.show', $sale) }}"
                                class="btn btn-info btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $sales->links() }}
    </div>
</div>
@stop
