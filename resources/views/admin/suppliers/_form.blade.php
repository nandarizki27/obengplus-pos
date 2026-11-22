
<div class="form-group">
    <label>Nama Supplier <span class="text-danger">*</span></label>
    <input type="text"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $supplier->name ?? '') }}"
           placeholder="Nama kontak atau pemasok"
           required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Nama Perusahaan</label>
    <input type="text"
           name="company_name"
           class="form-control"
           value="{{ old('company_name', $supplier->company_name ?? '') }}"
           placeholder="Nama toko atau perusahaan">
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text"
                   name="phone"
                   class="form-control"
                   value="{{ old('phone', $supplier->phone ?? '') }}"
                   placeholder="08xxxxxxxxxx">
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $supplier->email ?? '') }}"
                   placeholder="supplier@email.com">
        </div>
    </div>
</div>

<div class="form-group">
    <label>Alamat</label>
    <textarea name="address"
              class="form-control"
              rows="3"
              placeholder="Alamat lengkap supplier">{{ old('address', $supplier->address ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Catatan</label>
    <textarea name="notes"
              class="form-control"
              rows="2"
              placeholder="Catatan tambahan">{{ old('notes', $supplier->notes ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Status</label>
    <select name="is_active" class="form-control" required>
        <option value="1"
            {{ (string) old('is_active', $supplier->is_active ?? 1) === '1' ? 'selected' : '' }}>
            Aktif
        </option>
        <option value="0"
            {{ (string) old('is_active', $supplier->is_active ?? 1) === '0' ? 'selected' : '' }}>
            Nonaktif
        </option>
    </select>
</div>

<button type="submit" class="btn btn-primary">
    <i class="fas fa-save"></i> Simpan Supplier
</button>

<a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">
    Kembali
</a>
