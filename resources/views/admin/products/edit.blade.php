@extends('adminlte::page')

@section('title', 'Edit Produk')

@section('content_header')
    <h1>Edit Produk</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Perbarui Informasi Produk
        </div>

        <div class="card-body">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.products._form')
            </form>
        </div>
    </div>
@stop
