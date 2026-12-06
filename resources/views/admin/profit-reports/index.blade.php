@extends('adminlte::page')

@section('title', 'Laporan Laba Rugi')

@section('content_header')
    <h1>Laporan Laba Rugi</h1>
    <p class="text-muted">Ringkasan keuangan RAHAYU GEMILANG SEJAHTERA.</p>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Filter Periode</h3>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.profit-reports.index') }}">
            <div class="row">
                <div class="col-md-4">
                    <label>Tanggal Awal</label>
                    <input type="date" name="start_date" class="form-control"
                        value="{{ $startDate }}" required>
                </div>

                <div class="col-md-4">
                    <label>Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control"
                        value="{{ $endDate }}" required>
                </div>

                <div class="col-md-4 d-flex align-items-end mt-3">
                    <button type="submit" class="btn btn-primary me-2">
                        Tampilkan
                    </button>

                    <a href="{{ route('admin.profit-reports.index') }}"
                        class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        @if($errors->any())
            <div class="alert alert-danger mt-3">
                {{ $errors->first() }}
            </div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--info">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-cart3"></i></span>
                <div>
                    <span class="ob-stat-label">Total Omzet</span>
                    <strong class="ob-stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--warn">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-box-seam"></i></span>
                <div>
                    <span class="ob-stat-label">Harga Pokok Penjualan</span>
                    <strong class="ob-stat-value">Rp {{ number_format($totalCost, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--success">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-graph-up"></i></span>
                <div>
                    <span class="ob-stat-label">Laba Kotor</span>
                    <strong class="ob-stat-value">Rp {{ number_format($grossProfit, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--danger">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-wallet2"></i></span>
                <div>
                    <span class="ob-stat-label">Pengeluaran Operasional</span>
                    <strong class="ob-stat-value">Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary">
        <h3 class="card-title">Ringkasan Laba Bersih</h3>
    </div>

    <div class="card-body">
        <div class="d-flex justify-content-between border-bottom py-2">
            <span>Total Omzet</span>
            <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
        </div>

        <div class="d-flex justify-content-between border-bottom py-2">
            <span>Harga Pokok Penjualan</span>
            <strong>Rp {{ number_format($totalCost, 0, ',', '.') }}</strong>
        </div>

        <div class="d-flex justify-content-between border-bottom py-2">
            <span>Laba Kotor</span>
            <strong>Rp {{ number_format($grossProfit, 0, ',', '.') }}</strong>
        </div>

        <div class="d-flex justify-content-between border-bottom py-2">
            <span>Pengeluaran Operasional</span>
            <strong>Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong>
        </div>

        <div class="d-flex justify-content-between pt-3">
            <h4>Laba Bersih</h4>
            <h4 class="{{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                Rp {{ number_format($netProfit, 0, ',', '.') }}
            </h4>
        </div>
    </div>
</div>

@if($salesWithoutCost > 0)
    <div class="alert alert-warning">
        <strong>Perhatian:</strong>
        Terdapat {{ $salesWithoutCost }} detail transaksi lama yang belum memiliki data modal.
        Perhitungan laba belum mencakup detail tersebut secara akurat.
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Rincian Penjualan Harian</h3>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Omzet Produk</th>
                    <th>Modal Produk</th>
                    <th>Laba Kotor</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dailyReports as $report)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($report->report_date)->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($report->revenue, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($report->cost, 0, ',', '.') }}</td>
                        <td>
                            Rp {{ number_format($report->revenue - $report->cost, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data penjualan dengan modal pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop