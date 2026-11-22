@extends('adminlte::page')

@section('title', 'Penyesuaian Stok')

@section('content_header')
    <h1>Penyesuaian Stok</h1>
    <p class="text-muted">Catat penambahan atau pengurangan persediaan barang.</p>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Perubahan Stok</h3>
    </div>

    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.stocks.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Produk</label>
                <select name="product_id" class="form-control" required>
                    <option value="">-- Pilih Produk --</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->sku }} - {{ $product->name }}
                            (Stok: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Perubahan</label>
                <select name="type" class="form-control" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="masuk" {{ old('type') == 'masuk' ? 'selected' : '' }}>
                        Stok Masuk
                    </option>
                    <option value="keluar" {{ old('type') == 'keluar' ? 'selected' : '' }}>
                        Stok Keluar
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah Barang</label>
                <input type="number"
                    name="quantity"
                    class="form-control"
                    min="1"
                    value="{{ old('quantity') }}"
                    placeholder="Masukkan jumlah barang"
                    required>
            </div>

            <div class="form-group">
                <label>Alasan / Keterangan</label>
                <textarea name="notes"
                    class="form-control"
                    rows="4"
                    placeholder="Contoh: Barang rusak, stok fisik kurang, atau tambahan barang dari pemasok."
                    required>{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary"
                onclick="return confirm('Yakin ingin menyimpan perubahan stok ini?')">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>

            <a href="{{ route('admin.stocks.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@stop