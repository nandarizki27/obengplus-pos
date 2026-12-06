
@extends('adminlte::page')

@section('title', 'Pembelian Barang')

@section('content_header')
    <h1>Pembelian Barang</h1>
    <p class="text-muted">Riwayat pengadaan barang RAHAYU GEMILANG SEJAHTERA</p>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Pembelian</h3>
            <div class="card-tools">
                <a href="{{ route('admin.purchases.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Buat Pembelian
                </a>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Pembelian</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $purchase)
                        <tr>
                            <td>{{ $purchases->firstItem() + $loop->index }}</td>
                            <td>{{ $purchase->purchase_number }}</td>
                            <td>{{ $purchase->purchase_date->format('d/m/Y') }}</td>
                            <td>{{ $purchase->supplier->name }}</td>
                            <td>Rp {{ number_format($purchase->total, 0, ',', '.') }}</td>
                            <td>
                                @if($purchase->status === 'received')
                                    <span class="badge text-bg-success">Barang Masuk</span>
                                @else
                                    <span class="badge text-bg-warning">Draft</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.purchases.show', $purchase) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada transaksi pembelian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $purchases->links() }}
        </div>
    </div>

@stop
