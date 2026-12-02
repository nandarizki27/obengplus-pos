<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-graph-up-arrow me-1"></i>
            Grafik Penjualan &mdash; {{ $salesChart['title'] }}
        </h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end mb-3" id="chartFilter">
            <input type="hidden" name="start_date" value="{{ $startDate }}">
            <input type="hidden" name="end_date" value="{{ $endDate }}">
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

@push('js')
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
@endpush
