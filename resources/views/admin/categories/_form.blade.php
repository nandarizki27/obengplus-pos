<div class="mb-3">
    <label>Nama Kategori <span class="text-danger">*</span></label>

    <input type="text"
        name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $category->name ?? '') }}"
        placeholder="Contoh: Disinfektan & Antiseptik"
        required>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label>Deskripsi</label>

    <textarea name="description"
            class="form-control"
            rows="3"
            placeholder="Deskripsi kategori">{{ old('description', $category->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Status Kategori</label>

    <select name="is_active" class="form-select" required>
        <option value="1"
            {{ (string) old('is_active', $category->is_active ?? 1) === '1' ? 'selected' : '' }}>
            Aktif
        </option>

        <option value="0"
            {{ (string) old('is_active', $category->is_active ?? 1) === '0' ? 'selected' : '' }}>
            Nonaktif
        </option>
    </select>
</div>

<button type="submit" class="btn btn-primary">
    <i class="bi bi-floppy"></i> Simpan
</button>

<a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
    Kembali
</a>
