<div class="mb-3">
    <label>Kategori Pengeluaran</label>
    @php $selectedCategory = old('category', $expense->category ?? ''); @endphp
    <select name="category" id="expenseCategory" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach($categories as $category)
            <option value="{{ $category }}" {{ $selectedCategory == $category ? 'selected' : '' }}>{{ $category }}</option>
        @endforeach
        <option value="__new__" {{ $selectedCategory == '__new__' ? 'selected' : '' }}>+ Tambah kategori baru...</option>
    </select>
    <input type="text" name="new_category" id="newCategory" class="form-control mt-2 {{ $selectedCategory == '__new__' ? '' : 'd-none' }}"
        value="{{ old('new_category') }}" maxlength="100" placeholder="Nama kategori baru, contoh: Sewa Ruko">
    @error('category')
        <small class="text-danger">{{ $message }}</small>
    @enderror
    @error('new_category')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
@push('js')
<script>
    (function () {
        var sel = document.getElementById('expenseCategory'), inp = document.getElementById('newCategory');
        function sync() {
            var on = sel.value === '__new__';
            inp.classList.toggle('d-none', !on);
            inp.required = on;
            if (on) inp.focus();
        }
        sel.addEventListener('change', sync);
        inp.required = sel.value === '__new__';
    })();
</script>
@endpush

<div class="mb-3">
    <label>Keterangan</label>
    <input type="text" name="description" class="form-control"
        value="{{ old('description', $expense->description ?? '') }}"
        placeholder="Contoh: Pembayaran listrik bulan November" required>
    @error('description')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label>Nominal Pengeluaran (Rp)</label>
    <input type="text" inputmode="numeric" autocomplete="off" name="amount" class="form-control rupiah-input"
        value="{{ old('amount', $expense->amount ?? '') }}" required>
    @error('amount')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label>Tanggal Pengeluaran</label>
    <input type="date" name="expense_date" class="form-control"
        value="{{ old('expense_date', isset($expense) ? $expense->expense_date->format('Y-m-d') : now()->toDateString()) }}"
        required>
    @error('expense_date')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label>Metode Pembayaran</label>
    <select name="payment_method" class="form-select" required>
        <option value="cash" {{ old('payment_method', $expense->payment_method ?? 'cash') == 'cash' ? 'selected' : '' }}>Tunai</option>
        <option value="transfer" {{ old('payment_method', $expense->payment_method ?? '') == 'transfer' ? 'selected' : '' }}>Transfer</option>
        <option value="qris" {{ old('payment_method', $expense->payment_method ?? '') == 'qris' ? 'selected' : '' }}>QRIS</option>
    </select>
</div>

<div class="mb-3">
    <label>Catatan (Opsional)</label>
    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $expense->notes ?? '') }}</textarea>
</div>