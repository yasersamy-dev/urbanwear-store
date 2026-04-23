@extends('adminlte::page')

@section('title', 'Create Category')

@section('content_header')
    <h1 class="fw-bold mb-4">➕ Add Category</h1>
@stop

@section('content')

<div class="card shadow-sm border-0 p-4">

<form method="POST" action="{{ route('admin.categories.store') }}">
@csrf

<div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control form-control-lg">
</div>

<button class="btn btn-success px-4">Save</button>

</form>

</div>

@stop