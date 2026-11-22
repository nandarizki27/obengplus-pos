@extends('adminlte::page')

@section('title', 'Tambah Produk')

@section('content_header')
    <h1>Tambah Produk</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Informasi Produk Baru
        </div>

        <div class="card-body">
            @if($categories->isEmpty())
                <div class="alert alert-warning">

                    Belum ada kategori aktif. Silakan tambahkan kategori terlebih dahulu.
                </div>
            @else
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.products._form')
                </form>
            @endif
        </div>
    </div>
@stop
