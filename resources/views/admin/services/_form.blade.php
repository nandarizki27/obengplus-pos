<div class="mb-3">
    <label>Nama Jasa <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $service->name ?? '') }}" placeholder="Contoh: Jasa Pasang Head Unit" maxlength="150" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label>Tarif (Rp) <span class="text-danger">*</span></label>
    <input type="text" inputmode="numeric" autocomplete="off" name="price"
        class="form-control rupiah-input @error('price') is-invalid @enderror"
        value="{{ old('price', isset($service) ? (int) $service->price : '') }}" placeholder="0" required>
    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label>Keterangan (Opsional)</label>
    <textarea name="description" class="form-control" rows="2" maxlength="500"
        placeholder="Contoh: sudah termasuk kabel dan sekering">{{ old('description', $service->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="is_active" class="form-select" required>
        <option value="1" {{ (string) old('is_active', $service->is_active ?? 1) === '1' ? 'selected' : '' }}>Aktif (tampil di kasir)</option>
        <option value="0" {{ (string) old('is_active', $service->is_active ?? 1) === '0' ? 'selected' : '' }}>Nonaktif</option>
    </select>
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Kembali</a>
