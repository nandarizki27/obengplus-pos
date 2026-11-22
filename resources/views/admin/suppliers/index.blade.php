
@extends('adminlte::page')

@section('title', 'Data Supplier')

@section('content_header')
    <h1>Data Supplier</h1>
    <p class="text-muted">Kelola pemasok barang OBENGPLUS</p>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Supplier</h3>

            <div class="card-tools">
                <a href="{{ route('admin.suppliers.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Supplier
                </a>
            </div>
        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.suppliers.index') }}"
                  class="mb-3">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama, perusahaan, atau telepon..."
                           value="{{ request('search') }}">

                    <div class="input-group-append">
                        <button class="btn btn-primary">
                            <i class="fas fa-search"></i> Cari
                        </button>

                        <a href="{{ route('admin.suppliers.index') }}"
                           class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Supplier</th>
                            <th>Perusahaan</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suppliers as $supplier)
                            <tr>
                                <td>{{ $suppliers->firstItem() + $loop->index }}</td>
                                <td>{{ $supplier->name }}</td>
                                <td>{{ $supplier->company_name ?? '-' }}</td>
                                <td>{{ $supplier->phone ?? '-' }}</td>
                                <td>{{ $supplier->email ?? '-' }}</td>
                                <td>
                                    @if($supplier->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.suppliers.destroy', $supplier) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data supplier.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $suppliers->links() }}
        </div>
    </div>
@stop
