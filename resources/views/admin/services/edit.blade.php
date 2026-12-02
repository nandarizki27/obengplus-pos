@extends('adminlte::page')

@section('title', 'Edit Jasa')

@section('content_header')
    <h1>Edit Jasa</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.services._form')
        </form>
    </div>
</div>
@stop
