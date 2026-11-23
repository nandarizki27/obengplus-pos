@extends('adminlte::page')

@section('title', 'Tambah Pengguna')

@section('content_header')
    <h1>Tambah Pengguna</h1>
@stop

@section('content')
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Pengguna Baru</h3>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="card-body">
                @include('admin.users._form')
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-floppy"></i> Simpan Pengguna
                </button>

                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@stop