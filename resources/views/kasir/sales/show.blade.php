@extends('adminlte::page')

@section('title', 'Detail Transaksi')

@section('content_header')
    <h1>Detail Transaksi</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <strong>Invoice: {{ $sale->invoice_number }}</strong>
    </div>

    <div class="card-body">
        <div class="d-none d-print-block text-center mb-3">
            <h2 class="mb-0"><strong>OBENGPLUS</strong></h2>
            <p class="mb-0">Struk Penjualan</p>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <p><strong>Kasir:</strong> {{ $sale->user->name }}</p>
                <p><strong>Tanggal:</strong> {{ $sale->sale_date->format('d/m/Y H:i') }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Metode Pembayaran:</strong> {{ strtoupper($sale->payment_method) }}</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product->name }}</td>
                            <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <hr>

        <div class="row">
            <div class="col-md-6">
                <p><strong>Catatan:</strong> {{ $sale->notes ?: '-' }}</p>
            </div>
            <div class="col-md-6 text-end">
                <h5>Total: Rp {{ number_format($sale->total, 0, ',', '.') }}</h5>
                <h5>Dibayar: Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</h5>
                <h5>Kembalian: Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>

    <div class="card-footer no-print">
        <a href="{{ route('kasir.sales.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
</div>

@stop