@extends('adminlte::page')

@section('title', 'Tambah Pengeluaran')

@section('content_header')
    <h1>Tambah Pengeluaran</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                Periksa kembali data yang dimasukkan.
            </div>
        @endif

        <form action="{{ route('admin.expenses.store') }}" method="POST">
            @csrf
            @include('admin.expenses._form')

            <button type="submit" class="btn btn-primary">
                Simpan Pengeluaran
            </button>

            <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@stop