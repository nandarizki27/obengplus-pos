@extends('adminlte::page')

@section('title', 'Dashboard Kasir')

@section('content_header')
    <h1>Dashboard Kasir</h1>
    <p class="text-muted">Selamat bekerja, {{ auth()->user()->name }}!</p>
@stop

@section('content')

<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                <p>Penjualan Hari Ini</p>
            </div>
            <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $todayTransactions }}</h3>
                <p>Transaksi Hari Ini</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalTransactions }}</h3>
                <p>Total Transaksi Saya</p>
            </div>
            <div class="icon">
                <i class="fas fa-receipt"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $availableProducts }}</h3>
                <p>Produk Tersedia</p>
            </div>
            <div class="icon">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-th-large mr-2"></i> Menu Kasir
        </h3>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <a href="{{ route('kasir.sales.create') }}"
                   class="btn btn-success btn-lg btn-block py-3">
                    <i class="fas fa-cash-register mr-2"></i>
                    Transaksi Penjualan Baru
                </a>
            </div>

            <div class="col-md-6 mb-3">
                <a href="{{ route('kasir.sales.index') }}"
                   class="btn btn-primary btn-lg btn-block py-3">
                    <i class="fas fa-history mr-2"></i>
                    Riwayat Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-clock mr-2"></i> Lima Transaksi Terakhir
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