<div class="form-group">
    <label>Nama Lengkap</label>
    <input type="text" name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $user->name ?? '') }}"
        placeholder="Masukkan nama lengkap" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email"
        class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email', $user->email ?? '') }}"
        placeholder="Masukkan email" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Role / Hak Akses</label>
    <select name="role" class="form-control @error('role') is-invalid @enderror" required>
        <option value="">Pilih Role</option>
        <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>
            Admin
        </option>
        <option value="kasir" {{ old('role', $user->role ?? '') === 'kasir' ? 'selected' : '' }}>
            Kasir
        </option>
    </select>
    @error('role')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Password {{ isset($user) ? '(Kosongkan jika tidak ingin mengganti)' : '' }}</label>
    <input type="password" name="password"
        class="form-control @error('password') is-invalid @enderror"
        {{ isset($user) ? '' : 'required' }}
        placeholder="Minimal 8 karakter">
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Konfirmasi Password</label>
    <input type="password" name="password_confirmation"
        class="form-control"
        {{ isset($user) ? '' : 'required' }}
        placeholder="Ulangi password">
</div>