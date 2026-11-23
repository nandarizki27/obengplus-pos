@extends('adminlte::page')

@section('title', 'Dashboard Kasir')

@section('content_header')
    <h1>Dashboard Kasir</h1>
    <p class="text-muted">Selamat bekerja, {{ auth()->user()->name }}!</p>
@stop

@section('content')

<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="ob-stat ob-stat--success">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-cash-stack"></i></span>
                <div>
                    <span class="ob-stat-label">Penjualan Hari Ini</span>
                    <strong class="ob-stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="ob-stat ob-stat--info">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-cart3"></i></span>
                <div>
                    <span class="ob-stat-label">Transaksi Hari Ini</span>
                    <strong class="ob-stat-value">{{ $todayTransactions }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="ob-stat ob-stat--warn">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-receipt"></i></span>
                <div>
                    <span class="ob-stat-label">Total Transaksi Saya</span>
                    <strong class="ob-stat-value">{{ $totalTransactions }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="ob-stat ob-stat--gold">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-box-seam"></i></span>
                <div>
                    <span class="ob-stat-label">Produk Tersedia</span>
                    <strong class="ob-stat-value">{{ $availableProducts }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-grid me-2"></i> Menu Kasir
        </h3>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <a href="{{ route('kasir.sales.create') }}"
                   class="btn btn-success btn-lg w-100 py-3">
                    <i class="bi bi-cash-coin me-2"></i>
                    Transaksi Penjualan Baru
                </a>
            </div>

            <div class="col-md-6 mb-3">
                <a href="{{ route('kasir.sales.index') }}"
                   class="btn btn-primary btn-lg w-100 py-3">
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-clock me-2"></i> Lima Transaksi Terakhir
        </h3>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Invoice</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentSales as $sale)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $sale->invoice_number }}</td>
                        <td>{{ $sale->sale_date }}</td>
                        <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('kasir.sales.show', $sale) }}"
                               class="btn btn-info btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@stop