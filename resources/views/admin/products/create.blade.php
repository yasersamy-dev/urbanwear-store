@extends('adminlte::page')

@section('title', 'Create Product')

@section('content_header')
    <h1 class="fw-bold mb-4">➕ Add Product</h1>
@stop

@section('content')

<div class="card shadow-sm border-0 p-4">

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
@csrf

<div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control form-control-lg">
</div>

<div class="mb-3">
    <label>Price</label>
    <input name="price" class="form-control form-control-lg">
</div>

<div class="mb-3">
    <label>Stock</label>
    <input name="stock" class="form-control form-control-lg">
</div>

<div class="mb-3">
    <label>Image</label>
    <input type="file" name="image" class="form-control">
</div>

<div class="mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control">
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-success px-4">Save</button>

</form>

</div>

@stop