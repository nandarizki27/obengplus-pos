<div class="mb-3">
    <label>Kategori Pengeluaran</label>
    <select name="category" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach(['Listrik', 'Air', 'Internet', 'Transportasi', 'Perlengkapan Toko', 'Gaji', 'Perawatan', 'Lainnya'] as $category)
            <option value="{{ $category }}"
                {{ old('category', $expense->category ?? '') == $category ? 'selected' : '' }}>
                {{ $category }}
            </option>
        @endforeach
    </select>
    @error('category')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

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