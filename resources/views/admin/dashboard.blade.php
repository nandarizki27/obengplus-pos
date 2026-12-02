
@extends('adminlte::page')

@section('title', 'Dashboard OBENGPLUS')

@section('content_header')
    <h1>Dashboard OBENGPLUS</h1>
    <p class="text-muted">Ringkasan aktivitas toko hari ini.</p>
@stop

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--success">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-cash-stack"></i></span>
                <div>
                    <span class="ob-stat-label">Omzet Hari Ini</span>
                    <strong class="ob-stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong>
                </div>
            </div>
            <a href="{{ route('admin.sales.index') }}" class="ob-stat-link">Lihat Penjualan <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--info">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-cart3"></i></span>
                <div>
                    <span class="ob-stat-label">Transaksi Hari Ini</span>
                    <strong class="ob-stat-value">{{ $todayTransactions }}</strong>
                </div>
            </div>
            <a href="{{ route('admin.sales.index') }}" class="ob-stat-link">Lihat Transaksi <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--gold">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-box-seam"></i></span>
                <div>
                    <span class="ob-stat-label">Total Produk Aktif</span>
                    <strong class="ob-stat-value">{{ $totalProducts }}</strong>
                </div>
            </div>
            <a href="{{ route('admin.products.index') }}" class="ob-stat-link">Lihat Produk <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="ob-stat ob-stat--warn">
            <div class="ob-stat-main">
                <span class="ob-stat-icon"><i class="bi bi-exclamation-triangle"></i></span>
                <div>
                    <span class="ob-stat-label">Stok Menipis</span>
                    <strong class="ob-stat-value">{{ $lowStockCount }}</strong>
                </div>
            </div>
            <a href="#stok-menipis" class="ob-stat-link">Periksa Stok <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-graph-up-arrow me-1"></i>
            Grafik Penjualan &mdash; {{ $salesChart['title'] }}
        </h3>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3" id="chartFilter">
            <div class="col-auto">
                <label class="form-label mb-1">Tampilan</label>
                <select name="mode" class="form-select" id="chartMode" style="min-width:130px">
                    <option value="bulan" {{ $salesChart['mode'] === 'bulan' ? 'selected' : '' }}>Per Bulan</option>
                    <option value="hari" {{ $salesChart['mode'] === 'hari' ? 'selected' : '' }}>Per Hari</option>
                </select>
            </div>
            <div class="col-auto" id="yearWrap">
                <label class="form-label mb-1">Tahun</label>
                <select name="year" class="form-select" style="min-width:100px">
                    @foreach($salesChart['years'] as $y)
                        <option value="{{ $y }}" {{ $salesChart['year'] == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto" id="monthWrap">
                <label class="form-label mb-1">Bulan</label>
                <input type="month" name="month" class="form-control" value="{{ $salesChart['month'] }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Tampilkan</button>
            </div>
        </form>

        <div class="row text-center mb-3">
            <div class="col-6">
                <small class="text-muted d-block">Total Omzet</small>
                <strong>Rp {{ number_format($salesChart['totalRevenue'], 0, ',', '.') }}</strong>
            </div>
            <div class="col-6">
                <small class="text-muted d-block">Total Item Terjual</small>
                <strong>{{ number_format($salesChart['totalQuantity'], 0, ',', '.') }}</strong>
            </div>
        </div>

        <div style="position:relative;height:340px"><canvas id="salesChart"></canvas></div>

        <div class="table-responsive mt-3">
            <table class="table table-sm table-bordered text-center mb-0 no-stack" style="min-width:560px">
                <thead>
                    <tr>
                        <th class="text-start">{{ $salesChart['mode'] === 'bulan' ? 'Bulan' : 'Tgl' }}</th>
                        @foreach($salesChart['labels'] as $label)<th>{{ $label }}</th>@endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="text-start">Item</th>
                        @foreach($salesChart['quantity'] as $q)<td>{{ $q ?: '-' }}</td>@endforeach
                    </tr>
                    <tr>
                        <th class="text-start">Omzet (rb)</th>
                        @foreach($salesChart['revenue'] as $r)<td>{{ $r ? number_format($r / 1000, 0, ',', '.') : '-' }}</td>@endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-bar-chart-line me-1"></i>
                    Penjualan 7 Hari Terakhir
                </h3>
            </div>
            <div class="card-body">
                @php
                    $maxSales = max(1, max($chartValues));
                @endphp

                @foreach($chartLabels as $index => $label)
                    @php
                        $percentage = ($chartValues[$index] / $maxSales) * 100;
                    @endphp

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ $label }}</span>
                            <strong>Rp {{ number_format($chartValues[$index], 0, ',', '.') }}</strong>
                        </div>
                        <div class="progress" style="height: 18px;">
                            <div class="progress-bar bg-primary"
                                role="progressbar"
                                style="width: {{ $percentage }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-4" id="stok-menipis">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-exclamation-circle text-warning me-1"></i>
                    Stok Menipis
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Stok</th>
                            <th>Minimal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>
                                    <span class="badge text-bg-danger">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td>{{ $product->minimum_stock }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    Tidak ada stok menipis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.products.index') }}">
                    Kelola Produk
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-clock-history me-1"></i>
            Transaksi Terbaru
        </h3>
        <div class="card-tools">
            <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-primary">
                Lihat Semua
            </a>
        </div>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentSales as $sale)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $sale->invoice_number }}</td>
                        <td>{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                        <td>{{ strtoupper($sale->payment_method) }}</td>
                        <td>
                            <a href="{{ route('admin.sales.show', $sale) }}"
                                class="btn btn-info btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@section('js')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script>
(function () {
    const data = @json($salesChart);
    const css = getComputedStyle(document.documentElement);
    const brass = (css.getPropertyValue('--ob-brass') || '').trim() || '#b8892f';
    const ink = '#2b3a67';
    const rp = v => 'Rp ' + Number(v).toLocaleString('id-ID');
    const short = v => v >= 1e6 ? (v / 1e6).toLocaleString('id-ID', {maximumFractionDigits: 1}) + ' jt' : (v >= 1e3 ? Math.round(v / 1e3) + ' rb' : v);

    new Chart(document.getElementById('salesChart'), {
        data: {
            labels: data.labels,
            datasets: [
                {
                    type: 'bar', label: 'Jumlah item terjual', data: data.quantity, yAxisID: 'yQty',
                    backgroundColor: 'rgba(143,160,214,.55)', borderColor: 'rgba(143,160,214,1)', borderWidth: 1, maxBarThickness: 28, order: 2
                },
                {
                    type: 'line', label: 'Omzet (Rp)', data: data.revenue, yAxisID: 'yRev',
                    borderColor: ink, backgroundColor: ink, borderWidth: 2.5, tension: 0.4, cubicInterpolationMode: 'monotone',
                    pointRadius: 4, pointHoverRadius: 6, order: 1
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: c => c.dataset.yAxisID === 'yRev' ? ' Omzet: ' + rp(c.parsed.y) : ' Item terjual: ' + c.parsed.y } }
            },
            scales: {
                x: { grid: { display: false }, title: { display: true, text: data.mode === 'bulan' ? 'Bulan' : 'Tanggal' } },
                yQty: { position: 'left', beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Item' } },
                yRev: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, ticks: { callback: short }, title: { display: true, text: 'Omzet' } }
            }
        }
    });

    const mode = document.getElementById('chartMode');
    function sync() {
        document.getElementById('yearWrap').classList.toggle('d-none', mode.value !== 'bulan');
        document.getElementById('monthWrap').classList.toggle('d-none', mode.value !== 'hari');
    }
    mode.addEventListener('change', sync); sync();
})();
</script>
@stop
