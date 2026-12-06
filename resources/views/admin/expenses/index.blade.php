@extends('adminlte::page')

@section('title', 'Pengeluaran')

@section('content_header')
    <h1>Pengeluaran Operasional</h1>
    <p class="text-muted">Kelola seluruh pengeluaran perusahaan RAHAYU GEMILANG SEJAHTERA.</p>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="ob-stat ob-stat--danger">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-cash-stack"></i></span>
                <div>
                    <span class="ob-stat-label">Total Pengeluaran Sesuai Filter</span>
                    <strong class="ob-stat-value">Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pengeluaran</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#categoryModal">
                <i class="bi bi-tags"></i> Kelola Kategori
            </button>
            <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Pengeluaran
            </a>
        </div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.expenses.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari pengeluaran..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-3 mb-2">
                    <input type="date" name="start_date" class="form-control"
                        value="{{ request('start_date') }}">
                </div>

                <div class="col-md-3 mb-2">
                    <input type="date" name="end_date" class="form-control"
                        value="{{ request('end_date') }}">
                </div>

                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Pengeluaran</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Dicatat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $loop->iteration + ($expenses->currentPage() - 1) * $expenses->perPage() }}</td>
                            <td>{{ $expense->expense_number }}</td>
                            <td>{{ $expense->expense_date->format('d/m/Y') }}</td>
                            <td>{{ $expense->category }}</td>
                            <td>{{ $expense->description }}</td>
                            <td>Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                            <td>{{ strtoupper($expense->payment_method) }}</td>
                            <td>{{ $expense->user->name }}</td>
                            <td>
                                <a href="{{ route('admin.expenses.edit', $expense) }}"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.expenses.destroy', $expense) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada data pengeluaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $expenses->links() }}
    </div>
</div>

<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kategori Pengeluaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.expense-categories.store') }}" method="POST" class="d-flex gap-2 mb-3">
                    @csrf
                    <input type="text" name="name" class="form-control" maxlength="100" placeholder="Kategori baru, contoh: Sewa Ruko" required>
                    <button class="btn btn-primary text-nowrap" type="submit"><i class="bi bi-plus-lg"></i> Tambah</button>
                </form>

                @foreach($categories as $category)
                    @php $used = $categoryUsage[$category->name] ?? 0; @endphp
                    <div class="d-flex gap-2 align-items-center mb-2">
                        <form action="{{ route('admin.expense-categories.update', $category) }}" method="POST" class="d-flex gap-2 flex-grow-1">
                            @csrf @method('PUT')
                            <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" maxlength="100" required>
                            <button class="btn btn-warning btn-sm" type="submit" title="Simpan nama"><i class="bi bi-check2"></i></button>
                        </form>
                        <form action="{{ route('admin.expense-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit" @disabled($used) title="{{ $used ? 'Dipakai ' . $used . ' pengeluaran' : 'Hapus' }}"><i class="bi bi-trash3"></i></button>
                        </form>
                    </div>
                @endforeach
                <small class="text-muted">Kategori yang masih dipakai pengeluaran tidak bisa dihapus. Mengganti nama ikut mengubah pengeluaran lama.</small>
            </div>
        </div>
    </div>
</div>
@stop
