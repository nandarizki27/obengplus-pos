
@extends('adminlte::page')

@section('title', 'Detail Pembelian')

@section('content_header')
    <h1>Detail Pembelian</h1>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $purchase->purchase_number }}</h3>

            <div class="card-tools">
                @if($purchase->status === 'draft')
                    <span class="badge text-bg-warning">Draft</span>
                @else
                    <span class="badge text-bg-success">Barang Masuk</span>
                @endif
            </div>
        </div>

        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <p><strong>Supplier:</strong> {{ $purchase->supplier->name }}</p>
                    <p><strong>Tanggal:</strong> {{ $purchase->purchase_date->format('d/m/Y') }}</p>
                </div>

                <div class="col-md-6">
                    <p><strong>Petugas:</strong> {{ $purchase->user->name }}</p>
                    <p>
                        <strong>Status:</strong>
                        {{ $purchase->status === 'received' ? 'Barang Masuk' : 'Draft' }}
                    </p>

                    @if($purchase->received_at)
                        <p>
                            <strong>Dikonfirmasi:</strong>
                            {{ $purchase->received_at->format('d/m/Y H:i') }}
                        </p>
                    @endif
                </div>
            </div>

            <h5>Detail Produk</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Beli</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($purchase->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->product->sku }}</td>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end">Total Pembelian</th>
                            <th>Rp {{ number_format($purchase->total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($purchase->notes)
                <p><strong>Catatan:</strong> {{ $purchase->notes }}</p>
            @endif
        </div>

        <div class="card-footer">
            @if($purchase->status === 'draft')
                <form action="{{ route('admin.purchases.receive', $purchase) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Konfirmasi barang sudah diterima? Stok produk akan bertambah.')">
                    @csrf

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg"></i> Konfirmasi Barang Masuk
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.purchases.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

@stop
