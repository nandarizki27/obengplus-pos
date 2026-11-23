@extends('adminlte::page')

@section('title', 'Riwayat Transaksi')

@section('content_header')
    <h1>Riwayat Transaksi Saya</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <a href="{{ route('kasir.sales.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Transaksi Baru
        </a>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td>{{ $sales->firstItem() + $loop->index }}</td>
                        <td>{{ $sale->invoice_number }}</td>
                        <td>{{ $sale->sale_date }}</td>
                        <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                        <td>{{ strtoupper($sale->payment_method) }}</td>
                        <td>
                            <a href="{{ route('kasir.sales.show', $sale) }}"
                               class="btn btn-info btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $sales->links() }}
    </div>
</div>

@stop