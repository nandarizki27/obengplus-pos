
@extends('adminlte::page')

@section('title', 'Buat Pembelian')

@section('content_header')
    <h1>Buat Pembelian Barang</h1>
@stop

@section('content')

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.purchases.store') }}" method="POST">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Pembelian</h3>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" class="form-select" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                        @if($supplier->company_name)
                                            - {{ $supplier->company_name }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Tanggal Pembelian</label>
                            <input type="date"
                                   name="purchase_date"
                                   class="form-control"
                                   value="{{ old('purchase_date', date('Y-m-d')) }}"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Catatan</label>
                    <textarea name="notes"
                              class="form-control"
                              rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Produk yang Dibeli</h3>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="purchaseTable">
                        <thead>
                            <tr>
                                <th width="40%">Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Beli</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="purchaseItems">
                            <tr>
                                <td>
                                    <select name="product_id[]"
                                            class="form-select product-select"
                                            required>
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}"
                                                    data-price="{{ $product->purchase_price }}">
                                                {{ $product->sku }} - {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number"
                                           name="quantity[]"
                                           class="form-control quantity"
                                           min="1"
                                           value="1"
                                           required>
                                </td>
                                <td>
                                    <input type="text"
                                           inputmode="numeric"
                                           autocomplete="off"
                                           name="unit_price[]"
                                           class="form-control unit-price rupiah-input"
                                           value="0"
                                           required>
                                </td>
                                <td>
                                    <input type="text"
                                           class="form-control subtotal"
                                           value="0"
                                           readonly>
                                </td>
                                <td>
                                    <button type="button"
                                            class="btn btn-danger btn-sm remove-row"
                                            disabled>
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button type="button" id="addRow" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Produk
                </button>

                <hr>

                <div class="text-end">
                    <h4>Total Pembelian: <strong id="grandTotal">Rp 0</strong></h4>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit"
                        class="btn btn-primary"
                        onclick="return confirm('Simpan pembelian sebagai draft? Stok belum akan bertambah.')">
                    <i class="bi bi-floppy"></i> Simpan Draft
                </button>

                <a href="{{ route('admin.purchases.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </div>
    </form>

@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.getElementById('purchaseItems');
    const addButton = document.getElementById('addRow');
    const grandTotal = document.getElementById('grandTotal');

    function calculateTotal() {
        let total = 0;

        tbody.querySelectorAll('tr').forEach(row => {
            const quantity = Number(row.querySelector('.quantity').value) || 0;
            const price = rupiahToNumber(row.querySelector('.unit-price'));
            const subtotal = quantity * price;

            row.querySelector('.subtotal').value =
                subtotal.toLocaleString('id-ID');

            total += subtotal;
        });

        grandTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');

        tbody.querySelectorAll('.remove-row').forEach(button => {
            button.disabled = tbody.querySelectorAll('tr').length === 1;
        });
    }

    function attachEvents(row) {
        row.querySelector('.product-select').addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const price = selected.dataset.price || 0;

            rupiahSet(row.querySelector('.unit-price'), price);
            calculateTotal();
        });

        row.querySelector('.quantity').addEventListener('input', calculateTotal);
        row.querySelector('.unit-price').addEventListener('input', calculateTotal);

        row.querySelector('.remove-row').addEventListener('click', function () {
            row.remove();
            calculateTotal();
        });
    }

    addButton.addEventListener('click', function () {
        const firstRow = tbody.querySelector('tr');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.product-select').selectedIndex = 0;
        newRow.querySelector('.quantity').value = 1;
        newRow.querySelector('.unit-price').value = 0;
        newRow.querySelector('.subtotal').value = 0;

        tbody.appendChild(newRow);
        attachEvents(newRow);
        calculateTotal();
    });

    attachEvents(tbody.querySelector('tr'));
    calculateTotal();
});
</script>
@stop
