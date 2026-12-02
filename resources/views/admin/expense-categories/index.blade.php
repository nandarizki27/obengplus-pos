@extends('adminlte::page')

@section('title', 'Kategori Pengeluaran')

@section('content_header')
    <h1>Kategori Pengeluaran</h1>
    <p class="text-muted">Tambahkan sendiri kategori sesuai kebutuhan toko. Kategori ini muncul di form pengeluaran.</p>
@stop

@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Tambah Kategori</h3></div>
            <div class="card-body">
                <form action="{{ route('admin.expense-categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Nama Kategori</label>
                        <input type="text" name="name" class="form-control" maxlength="100" placeholder="Contoh: Sewa Ruko" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit"><i class="bi bi-plus-lg"></i> Tambah</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Kategori</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle no-stack">
                    <thead>
                        <tr><th>Nama Kategori</th><th width="110">Dipakai</th><th width="190">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            @php $used = $usage[$category->name] ?? 0; @endphp
                            <tr>
                                <td>
                                    <form action="{{ route('admin.expense-categories.update', $category) }}" method="POST" class="d-flex gap-2" id="f{{ $category->id }}">
                                        @csrf @method('PUT')
                                        <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" maxlength="100" required>
                                    </form>
                                </td>
                                <td>{{ $used }} pengeluaran</td>
                                <td>
                                    <button type="submit" form="f{{ $category->id }}" class="btn btn-warning btn-sm"><i class="bi bi-check2"></i> Simpan</button>
                                    <form action="{{ route('admin.expense-categories.destroy', $category) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" @disabled($used) title="{{ $used ? 'Masih dipakai pada pengeluaran' : '' }}"><i class="bi bi-trash3"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop
