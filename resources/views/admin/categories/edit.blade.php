@extends('adminlte::page')

@section('title', 'Edit Category')

@section('content_header')
    <h1 class="fw-bold mb-4">✏️ Edit Category</h1>
@stop

@section('content')

<div class="card shadow-sm border-0 p-4">

<form method="POST" action="{{ route('admin.categories.update',$category) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Name</label>
    <input name="name" value="{{ $category->name }}" class="form-control form-control-lg">
</div>

<div class="mb-3">
    <label>Slug</label>
    <input value="{{ $category->slug }}" class="form-control" disabled>
</div>

<button class="btn btn-primary px-4">Update</button>

</form>

</div>

@stop