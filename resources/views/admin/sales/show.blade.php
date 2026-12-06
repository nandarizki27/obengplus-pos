
@extends('adminlte::page')

@section('title', 'Detail Penjualan')

@section('content_header')
    <h1>Detail Penjualan</h1>
@stop

@section('content')
<div class="card no-print">
    <div class="card-body">
        <div class="mb-2 text-muted small">Nota resmi perusahaan (A5) &mdash; cetak, kirim ke WhatsApp pelanggan sebagai PDF, atau unduh.</div>
        @include('admin.sales._nota_actions')
    </div>
</div>

<div class="card">
    <div class="card-header no-print">
        <h3 class="card-title">Informasi Transaksi</h3>
        <div class="card-tools">
            <button onclick="window.print()" class="btn btn-success btn-sm">
                <i class="bi bi-printer"></i> Cetak Struk
            </button>
            <a href="{{ route('admin.sales.index') }}" class="btn btn-secondary btn-sm">
                Kembali
            </a>
        </div>
    </div>

    <div class="card-body" id="receipt">
        <div class="text-center mb-4">
            <h2><strong>RAHAYU GEMILANG SEJAHTERA</strong></h2>
            <p>Struk Penjualan</p>
            <hr>
        </div>

        <table class="table table-borderless">
            <tr>
                <td width="35%">No. Invoice</td>
                <td>: {{ $sale->invoice_number }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: {{ $sale->sale_date->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td>: {{ $sale->user->name }}</td>
            </tr>
            @if($sale->customer_name || $sale->customer_phone)
            <tr>
                <td>Pelanggan</td>
                <td>: {{ $sale->customer_name ?: '-' }} {{ $sale->customer_phone ? '(' . $sale->customer_phone . ')' : '' }}</td>
            </tr>
            @endif
        </table>

        <hr>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                    <tr>
                        <td>{{ $item->display_name }}</td>
                        <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row justify-content-end">
            <div class="col-md-5">
                <table class="table">
                    @if($sale->discount > 0)
                    <tr>
                        <td>Diskon</td>
                        <td class="text-end">- Rp {{ number_format($sale->discount, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th>Total</th>
                        <th class="text-end">Rp {{ number_format($sale->total, 0, ',', '.') }}</th>
                    </tr>
                    <tr>
                        <td>Pembayaran</td>
                        <td class="text-end">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Kembalian</td>
                        <td class="text-end">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Metode</td>
                        <td class="text-end">{{ strtoupper($sale->payment_method) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($sale->notes)
            <p><strong>Catatan:</strong> {{ $sale->notes }}</p>
        @endif

        <hr>

        <div class="text-center">
            <p>Terima kasih telah berbelanja di RAHAYU GEMILANG SEJAHTERA.</p>
            <p>Semoga perjalanan Anda menyenangkan!</p>
        </div>
    </div>
</div>
@stop

