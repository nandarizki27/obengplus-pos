@extends('adminlte::page')

@section('title', 'Edit Pengeluaran')

@section('content_header')
    <h1>Edit Pengeluaran</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                Periksa kembali data yang dimasukkan.
            </div>
        @endif

        <form action="{{ route('admin.expenses.update', $expense) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.expenses._form')

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@stop