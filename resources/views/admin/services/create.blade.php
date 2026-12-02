@extends('adminlte::page')

@section('title', 'Tambah Jasa')

@section('content_header')
    <h1>Tambah Jasa</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.services.store') }}" method="POST">
            @csrf
            @include('admin.services._form')
        </form>
    </div>
</div>
@stop
