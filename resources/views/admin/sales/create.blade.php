
@extends('adminlte::page')

@section('title', 'Kasir')

@section('content_header')
    <h1>Kasir Penjualan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="itemTabs">
                    <li class="nav-item"><button type="button" class="nav-link active" data-tab="products"><i class="bi bi-box-seam"></i> Produk</button></li>
                    <li class="nav-item"><button type="button" class="nav-link" data-tab="services"><i class="bi bi-tools"></i> Jasa</button></li>
                </ul>
            </div>
            <div class="card-body">
                <input type="text" id="searchProduct" class="form-control mb-3" placeholder="Cari nama produk atau SKU...">

                <div class="table-responsive pos-products-wrap" id="tab-products">
                    <table class="table table-bordered table-hover no-stack pos-products">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="productList">
                            @foreach($products as $product)
                                <tr class="product-row"
                                    data-name="{{ strtolower($product->name) }}"
                                    data-sku="{{ strtolower($product->sku) }}">
                                    <td>
                                        <strong>{{ $product->name }}</strong><br>
                                        <small>{{ $product->sku }}</small>
                                    </td>
                                    <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>
                                        <button type="button"
                                            class="btn btn-primary btn-sm add-product"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-price="{{ $product->selling_price }}"
                                            data-stock="{{ $product->stock }}">
                                            <i class="bi bi-plus-lg"></i> Tambah
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="table-responsive pos-products-wrap d-none" id="tab-services">
                    <table class="table table-bordered table-hover no-stack pos-products">
                        <thead>
                            <tr>
                                <th>Jasa</th>
                                <th>Tarif</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($services as $service)
                                <tr class="service-row" data-name="{{ strtolower($service->name) }}">
                                    <td>
                                        <strong>{{ $service->name }}</strong>
                                        @if($service->description)<br><small>{{ $service->description }}</small>@endif
                                    </td>
                                    <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm add-service"
                                            data-id="{{ $service->id }}"
                                            data-name="{{ $service->name }}"
                                            data-price="{{ $service->price }}">
                                            <i class="bi bi-plus-lg"></i> Tambah
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Belum ada jasa. Admin dapat menambahkannya di menu Jasa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <form action="{{ auth()->user()->role === 'kasir' ? route('kasir.sales.store') : route('admin.sales.store') }}" method="POST" id="saleForm">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Keranjang Belanja</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered no-stack pos-cart">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th width="90">Jumlah</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cartItems">
                                <tr id="emptyCart">
                                    <td colspan="4" class="text-center text-muted">
                                        Belum ada produk
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <label>Kepada (Opsional)</label>
                            <input type="text" name="customer_name" class="form-control" maxlength="100" placeholder="Nama pelanggan">
                        </div>
                        <div class="col-12">
                            <label>No. HP / WhatsApp (Opsional)</label>
                            <input type="tel" name="customer_phone" id="customerPhone" class="form-control" inputmode="tel" maxlength="30" placeholder="08xxxxxxxxxx">
                            @error('customer_phone')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span id="subtotalText">Rp 0</span>
                    </div>
                    <div class="mb-2 mt-2">
                        <label>Diskon (Opsional)</label>
                        <input type="text" inputmode="numeric" autocomplete="off" name="discount" id="discountInput" class="form-control rupiah-input" placeholder="0">
                        @error('discount')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <h4>Total</h4>
                        <h4 id="grandTotal">Rp 0</h4>
                    </div>

                    <input type="hidden" name="total" id="totalInput">

                    
<div class="mb-3 mt-3">
    <label>Jumlah Pembayaran</label>
    <input type="text" inputmode="numeric" autocomplete="off" name="paid_amount" id="paidAmount" class="form-control rupiah-input" placeholder="0" required>

    <div class="row mt-2">
        <div class="col-6 mb-2">
            <button type="button" class="btn btn-outline-primary w-100 payment-option" data-value="exact">
                Uang Pas
            </button>
        </div>
        <div class="col-6 mb-2">
            <button type="button" class="btn btn-outline-primary w-100 payment-option" data-value="50000">
                Rp50.000
            </button>
        </div>
        <div class="col-6 mb-2">
            <button type="button" class="btn btn-outline-primary w-100 payment-option" data-value="100000">
                Rp100.000
            </button>
        </div>
        <div class="col-6 mb-2">
            <button type="button" class="btn btn-outline-primary w-100 payment-option" data-value="200000">
                Rp200.000
            </button>
        </div>
    </div>

    @error('paid_amount')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>


                    <div class="mb-3">
                        <label>Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="cash">Tunai</option>
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Kembalian</label>
                        <h4 id="changeAmount">Rp 0</h4>
                    </div>

                    <div class="mb-3">
                        <label>Catatan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100" id="submitSale">
                        <i class="bi bi-cash-coin"></i> Simpan Transaksi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@stop

@section('js')
<script>
    const cart = {};
    const rupiah = value => 'Rp ' + Number(value).toLocaleString('id-ID');

    function renderCart() {
        const cartItems = document.getElementById('cartItems');
        const emptyCart = document.getElementById('emptyCart');

        cartItems.innerHTML = '';

        let total = 0;
        let index = 0;

        Object.entries(cart).forEach(([key, item]) => {
            const subtotal = item.price * item.quantity;
            total += subtotal;

            const row = document.createElement('tr');

            const nameCell = document.createElement('td');
            nameCell.textContent = item.name;
            if (item.type === 'service') {
                const tag = document.createElement('span');
                tag.className = 'badge text-bg-info ms-1';
                tag.textContent = 'Jasa';
                nameCell.appendChild(tag);
            }

            const quantityCell = document.createElement('td');
            const quantityInput = document.createElement('input');
            quantityInput.type = 'number';
            quantityInput.min = '1';
            if (item.stock !== null) quantityInput.max = String(item.stock);
            quantityInput.value = item.quantity;
            quantityInput.className = 'form-control form-control-sm';

            quantityInput.addEventListener('change', function () {
                const quantity = parseInt(this.value);

                if (!Number.isInteger(quantity) || quantity < 1 || (item.stock !== null && quantity > item.stock)) {
                    alert('Jumlah melebihi stok yang tersedia.');
                    this.value = item.quantity;
                    return;
                }

                item.quantity = quantity;
                renderCart();
            });

            const typeInput = document.createElement('input');
            typeInput.type = 'hidden';
            typeInput.name = `item_type[${index}]`;
            typeInput.value = item.type;

            const productInput = document.createElement('input');
            productInput.type = 'hidden';
            productInput.name = `item_id[${index}]`;
            productInput.value = item.id;

            const quantityHidden = document.createElement('input');
            quantityHidden.type = 'hidden';
            quantityHidden.name = `quantity[${index}]`;
            quantityHidden.value = item.quantity;

            quantityCell.appendChild(quantityInput);
            quantityCell.appendChild(typeInput);
            quantityCell.appendChild(productInput);
            quantityCell.appendChild(quantityHidden);

            const subtotalCell = document.createElement('td');
            subtotalCell.textContent = rupiah(subtotal);

            const actionCell = document.createElement('td');
            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn btn-danger btn-sm';
            removeButton.textContent = 'X';
            removeButton.addEventListener('click', function () {
                delete cart[key];
                renderCart();
            });

            actionCell.appendChild(removeButton);

            row.appendChild(nameCell);
            row.appendChild(quantityCell);
            row.appendChild(subtotalCell);
            row.appendChild(actionCell);

            cartItems.appendChild(row);
            index++;
        });

        if (index === 0) {
            cartItems.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Belum ada produk</td></tr>';
        }

        const discount = Math.min(rupiahToNumber(document.getElementById('discountInput')), total);
        const net = total - discount;

        document.getElementById('subtotalText').textContent = rupiah(total);
        document.getElementById('grandTotal').textContent = rupiah(net);
        document.getElementById('totalInput').value = net;
        updateChange();
    }

    function updateChange() {
        const total = Number(document.getElementById('totalInput').value || 0);
        const paid = rupiahToNumber(document.getElementById('paidAmount'));
        const change = paid - total;

        document.getElementById('changeAmount').textContent = rupiah(Math.max(0, change));
    }

    document.querySelectorAll('.add-product').forEach(button => {
        button.addEventListener('click', function () {
            const key = 'product:' + this.dataset.id;

            if (cart[key]) {
                if (cart[key].quantity >= cart[key].stock) {
                    alert('Stok produk tidak mencukupi.');
                    return;
                }

                cart[key].quantity++;
            } else {
                cart[key] = {
                    type: 'product',
                    id: this.dataset.id,
                    name: this.dataset.name,
                    price: Number(this.dataset.price),
                    stock: Number(this.dataset.stock),
                    quantity: 1
                };
            }

            renderCart();
        });
    });

    document.querySelectorAll('.add-service').forEach(button => {
        button.addEventListener('click', function () {
            const key = 'service:' + this.dataset.id;

            if (cart[key]) {
                cart[key].quantity++;
            } else {
                cart[key] = {
                    type: 'service',
                    id: this.dataset.id,
                    name: this.dataset.name,
                    price: Number(this.dataset.price),
                    stock: null,
                    quantity: 1
                };
            }

            renderCart();
        });
    });

    let activeTab = 'products';
    document.querySelectorAll('#itemTabs [data-tab]').forEach(tab => {
        tab.addEventListener('click', function () {
            activeTab = this.dataset.tab;
            document.querySelectorAll('#itemTabs .nav-link').forEach(t => t.classList.toggle('active', t === this));
            document.getElementById('tab-products').classList.toggle('d-none', activeTab !== 'products');
            document.getElementById('tab-services').classList.toggle('d-none', activeTab !== 'services');
            const search = document.getElementById('searchProduct');
            search.placeholder = activeTab === 'products' ? 'Cari nama produk atau SKU...' : 'Cari nama jasa...';
            search.dispatchEvent(new Event('input'));
        });
    });

    document.getElementById('searchProduct').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        document.querySelectorAll('.product-row').forEach(row => {
            const name = row.dataset.name;
            const sku = row.dataset.sku;

            row.style.display = name.includes(keyword) || sku.includes(keyword) ? '' : 'none';
        });

        document.querySelectorAll('.service-row').forEach(row => {
            row.style.display = row.dataset.name.includes(keyword) ? '' : 'none';
        });
    });

    document.getElementById('paidAmount').addEventListener('input', updateChange);
    document.getElementById('discountInput').addEventListener('input', renderCart);

document.querySelectorAll('.payment-option').forEach(button => {
    button.addEventListener('click', function () {
        const total = Number(document.getElementById('totalInput').value);
        const paidInput = document.getElementById('paidAmount');

        if (this.dataset.value === 'exact') {
            rupiahSet(paidInput, total);
        } else {
            const nominal = Number(this.dataset.value);
            const currentPaid = rupiahToNumber(paidInput);

            rupiahSet(paidInput, currentPaid + nominal);
        }

        updateChange();
    });
});


    
document.getElementById('saleForm').addEventListener('submit', function (event) {
    if (Object.keys(cart).length === 0) {
        event.preventDefault();
        alert('Keranjang masih kosong.');
        return;
    }

    const total = Number(document.getElementById('totalInput').value);
    const paid = Number(document.getElementById('paidAmount').value);

    if (paid < total) {
        event.preventDefault();
        alert('Jumlah pembayaran masih kurang.');
        return;
    }

    const submitButton = document.getElementById('submitSale');

    if (submitButton.disabled) {
        event.preventDefault();
        return;
    }

    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses Transaksi...';
});


    renderCart();
</script>
@stop
