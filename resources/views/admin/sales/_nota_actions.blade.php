@php
    $notaNo = $sale->invoice_number;
    $notaSale = [
        'no' => $notaNo,
        'date' => $sale->sale_date->format('d/m/Y'),
        'customer' => (string) $sale->customer_name,
        'phone' => (string) $sale->customer_phone,
        'discount' => (float) $sale->discount,
        'total' => (float) $sale->total,
        'items' => $sale->items->map(fn ($i) => [
            'q' => $i->quantity,
            'n' => $i->display_name,
            'p' => (float) $i->unit_price,
            's' => (float) $i->subtotal,
        ])->values(),
    ];
    $notaConfig = array_merge(
        collect(config('nota'))->only(['name', 'address', 'phone', 'email', 'instagram', 'facebook', 'banks', 'footer', 'notice'])->all(),
        ['logo' => file_exists(public_path(config('nota.logo'))) ? asset(config('nota.logo')) : null]
    );
@endphp

<div id="notaData" class="d-none"
     data-config='@json($notaConfig)'
     data-sale='@json($notaSale)'></div>

<div class="no-print d-flex flex-wrap gap-2">
    <button type="button" class="btn btn-primary" data-nota="print">
        <i class="bi bi-printer"></i> Cetak Nota
    </button>
    <button type="button" class="btn btn-success" data-nota="whatsapp">
        <i class="bi bi-whatsapp"></i> Kirim WhatsApp (PDF)
    </button>
    <button type="button" class="btn btn-outline-secondary" data-nota="download">
        <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
    </button>
</div>

@push('js')
<script src="{{ asset('vendor/jspdf/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('js/nota-pdf.js') }}?v={{ @filemtime(public_path('js/nota-pdf.js')) }}"></script>
@endpush
