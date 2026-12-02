
@extends('adminlte::page')

@section('title', 'Product Details')

@section('content')

@include('admin.products._styles')

<div class="product-page">

    <div class="product-header">
        <div>
            <h1><i class="fas fa-box text-primary mr-2"></i> Product Details</h1>
            <p>View product information and inventory details.</p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-light border product-btn">
            <i class="fas fa-arrow-left mr-1"></i> Back to Products
        </a>
    </div>

    <div class="product-card">

        <div class="product-card-header d-flex justify-content-between align-items-center flex-wrap">

            <h5>Product Overview</h5>

            <span class="badge badge-light border px-3 py-2">
                Product #{{ $product->id }}
            </span>

        </div>

        <div class="product-card-body">

            <div class="row align-items-center">

                {{-- Product Image --}}
                <div class="col-lg-5 text-center mb-4 mb-lg-0">

                    @php
                        $imagePath = $product->image;
                    
                        $imagePath = preg_replace('#^(public/|storage/)#', '', $imagePath);
                    @endphp
                    
                    <img src="{{ asset('storage/' . $imagePath) }}"
                         alt="{{ $product->name }}"
                         class="rounded shadow"
                         style="width: 200px; height: 200px; object-fit: cover;">
                                    </div>

                {{-- Product Information --}}
                <div class="col-lg-7">

                    <div class="mb-4">
                        <span class="badge badge-primary px-3 py-2 mb-3">
                            Product Information
                        </span>

                        <h2 class="font-weight-bold text-dark mb-2">
                            {{ $product->name }}
                        </h2>

                        <h3 class="text-success font-weight-bold mb-0">
                            ${{ number_format($product->price, 2) }}
                        </h3>
                    </div>

                    <div class="row">

                        <div class="col-sm-6 mb-3">
                            <div class="product-info-box">
                                <div class="product-info-label">
                                    <i class="fas fa-cubes mr-1"></i> Available Stock
                                </div>

                                <div class="product-info-value">
                                    {{ $product->stock }}
                                    <small class="text-muted font-weight-normal">Units</small>
                                </div>

                                <div class="mt-2">
                                    @if($product->stock > 0)
                                        <span class="badge badge-success">
                                            <i class="fas fa-check-circle mr-1"></i> In Stock
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            <i class="fas fa-times-circle mr-1"></i> Out of Stock
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="product-info-box">
                                <div class="product-info-label">
                                    <i class="fas fa-tags mr-1"></i> Category
                                </div>

                                <div class="product-info-value">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="product-info-box">
                                <div class="product-info-label">
                                    <i class="fas fa-hashtag mr-1"></i> Product ID
                                </div>

                                <div class="product-info-value">
                                    #{{ $product->id }}
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="product-info-box">
                                <div class="product-info-label">
                                    <i class="fas fa-dollar-sign mr-1"></i> Product Price
                                </div>

                                <div class="product-info-value text-success">
                                    ${{ number_format($product->price, 2) }}
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="product-actions mt-3">

                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="btn btn-primary product-btn">
                            <i class="fas fa-edit mr-1"></i> Edit Product
                        </a>

                        <a href="{{ route('admin.products.index') }}"
                           class="btn btn-light border product-btn">
                            <i class="fas fa-list mr-1"></i> All Products
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@stop
