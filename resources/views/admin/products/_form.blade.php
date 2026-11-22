<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Kode SKU <span class="text-danger">*</span></label>
            <input type="text"
                   name="sku"
                   class="form-control @error('sku') is-invalid @enderror"
                   value="{{ old('sku', $product->sku ?? '') }}"
                   placeholder="Contoh: LED-001"
                   required>
            @error('sku')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Nama Produk <span class="text-danger">*</span></label>
            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $product->name ?? '') }}"
                   placeholder="Contoh: Lampu LED H4"
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Kategori <span class="text-danger">*</span></label>
            <select name="category_id"
                    class="form-control @error('category_id') is-invalid @enderror"
                    required>
                <option value="">-- Pilih Kategori --</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ (string) old('category_id', $product->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Merek</label>
            <input type="text"
                   name="brand"
                   class="form-control"
                   value="{{ old('brand', $product->brand ?? '') }}"
                   placeholder="Contoh: Osram">
        </div>
    </div>
</div>

<div class="form-group">
    <label>Kesesuaian Kendaraan</label>
    <input type="text"
           name="compatible_vehicle"
           class="form-control"
           value="{{ old('compatible_vehicle', $product->compatible_vehicle ?? '') }}"
           placeholder="Contoh: Toyota Avanza 2015-2022">
    <small class="text-muted">Boleh dikosongkan jika produk bersifat universal.</small>
</div>

<hr>
<h5 class="font-weight-bold mb-3">Informasi Harga</h5>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Harga Modal (Rp) <span class="text-danger">*</span></label>
            <input type="number"
                   name="purchase_price"
                   class="form-control"
                   min="0"
                   step="0.01"
                   value="{{ old('purchase_price', $product->purchase_price ?? '') }}"
                   placeholder="Contoh: 150000"
                   required>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Harga Jual (Rp) <span class="text-danger">*</span></label>
            <input type="number"
                   name="selling_price"
                   class="form-control"
                   min="0"
                   step="0.01"
                   value="{{ old('selling_price', $product->selling_price ?? '') }}"
                   placeholder="Contoh: 200000"
                   required>
        </div>
    </div>
</div>

<hr>
<h5 class="font-weight-bold mb-3">Informasi Persediaan</h5>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Stok Awal <span class="text-danger">*</span></label>
            <input type="number"
                   name="stock"
                   class="form-control"
                   min="0"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   required>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Minimum Stok <span class="text-danger">*</span></label>
            <input type="number"
                   name="minimum_stock"
                   class="form-control"
                   min="0"
                   value="{{ old('minimum_stock', $product->minimum_stock ?? 5) }}"
                   required>
        </div>
    </div>
</div>

<div class="form-group">
    <label>Deskripsi Produk</label>
    <textarea name="description"
              class="form-control"
              rows="3"
              placeholder="Keterangan tambahan produk">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Status Produk</label>
    <select name="is_active" class="form-control" required>
        <option value="1"
            {{ (string) old('is_active', $product->is_active ?? 1) === '1' ? 'selected' : '' }}>
            Aktif
        </option>
        <option value="0"
            {{ (string) old('is_active', $product->is_active ?? 1) === '0' ? 'selected' : '' }}>
            Nonaktif
        </option>
    </select>
</div>


<hr>
<h5 class="font-weight-bold mb-3">Foto Produk</h5>

<div class="form-group">
    <label>Upload Foto</label>

    <input type="file"
           name="image"
           class="form-control-file @error('image') is-invalid @enderror"
           accept="image/jpeg,image/png,image/webp">

    <small class="text-muted">
        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
    </small>

    @error('image')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

@if(!empty($product->image))
    <div class="form-group">
        <label>Foto Saat Ini</label>
        <br>
        <img src="{{ asset('storage/' . $product->image) }}"
             alt="Foto {{ $product->name }}"
             style="width: 150px; height: 120px; object-fit: cover; border-radius: 8px;">
    </div>
@endif


<button type="submit" class="btn btn-primary">
    <i class="fas fa-save"></i> Simpan Produk
</button>

<a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
    Kembali
</a>
