@extends('adminlte::page')

@section('title', 'Edit Product')

@section('content_header')
    <h1 class="fw-bold mb-4">✏️ Edit Product</h1>
@stop

@section('content')

<div class="card shadow-sm border-0 p-4">

<form method="POST" action="{{ route('admin.products.update',$product) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Name</label>
    <input name="name" value="{{ $product->name }}" class="form-control form-control-lg">
</div>

<div class="mb-3">
    <label>Price</label>
    <input name="price" value="{{ $product->price }}" class="form-control form-control-lg">
</div>

<div class="mb-3">
    <label>Stock</label>
    <input name="stock" value="{{ $product->stock }}" class="form-control form-control-lg">
</div>

<div class="mb-3">
    <label>Current Image</label><br>
    <img src="{{ asset($product->image) }}" width="120" class="rounded shadow mb-2">
</div>

<div class="mb-3">
    <label>Change Image</label>
    <input type="file" name="image" class="form-control">
</div>

<div class="mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control">
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" 
                {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
</div>

<button class="btn btn-primary px-4">Update</button>

</form>

</div>

@stop