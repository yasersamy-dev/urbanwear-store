@extends('adminlte::page')

@section('title', 'Product Details')

@section('content_header')
    <h1 class="fw-bold mb-4">👁 Product Details</h1>
@stop

@section('content')

<div class="card shadow-sm border-0 p-4 text-center">

    <img src="{{ asset($product->image) }}" 
         class="rounded shadow mb-4"
         style="width:200px;height:200px;object-fit:cover">

    <h2 class="fw-bold">{{ $product->name }}</h2>

    <p class="text-success fs-4">${{ $product->price }}</p>

    <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }} p-2 mb-3">
        Stock: {{ $product->stock }}
    </span>

    <p class="text-muted">
        Category: {{ $product->category->name ?? '-' }}
    </p>

    <div class="mt-3">
        <a href="{{ route('admin.products.edit',$product) }}" class="btn btn-warning">
            ✏️ Edit
        </a>

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            ⬅ Back
        </a>
    </div>

</div>

@stop