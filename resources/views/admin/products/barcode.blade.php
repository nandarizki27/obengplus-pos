@extends('adminlte::page')

@section('title', 'Barcode Produk')

@section('content_header')
    <h1>Barcode Produk</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body text-center">

            <h3>{{ $product->name }}</h3>

            <p class="text-muted">
                SKU: {{ $product->sku }}
            </p>

            @php
                $generator = new \Picqer\Barcode\BarcodeGeneratorSVG();

                $barcode = $generator->getBarcode(
                    $product->sku,
                    $generator::TYPE_CODE_128,
                    2,
                    70
                );
            @endphp

            <div class="my-4">
                {!! $barcode !!}
            </div>

            <h5>{{ $product->sku }}</h5>

            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer"></i> Cetak Barcode
            </button>

            <a href="{{ route('admin.products.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>
    </div>

@stop

@section('css')
<style>
    @media print {
        body {
            background: white !important;
        }

        .main-sidebar,
        .main-header,
        .content-header,
        .main-footer,
        .btn,
        .no-print {
            display: none !important;
        }

        .content-wrapper {
            margin: 0 !important;
            background: white !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@stop
