
@extends('adminlte::page')

@section('title', 'Edit Product')

@section('content')

@include('admin.products._styles')

<div class="product-page">

    <div class="product-header">
        <div>
            <h1><i class="fas fa-edit text-primary mr-2"></i> Edit Product</h1>
            <p>Update product information and manage its inventory.</p>
        </div>

        <a href="{{ route('admin.products.show', $product) }}"
           class="btn btn-light border product-btn">
            <i class="fas fa-arrow-left mr-1"></i> Back to Details
        </a>
    </div>

    <form method="POST"
          action="{{ route('admin.products.update', $product) }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="product-card">

            <div class="product-card-header">
                <h5>
                    <i class="fas fa-box-open text-primary mr-2"></i>
                    Update Product Information
                </h5>
            </div>

            <div class="product-card-body">

                <div class="row">

                    <div class="col-md-8">

                        <div class="form-group mb-4">
                            <label class="product-label">Product Name</label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $product->name) }}"
                                   class="form-control product-input @error('name') is-invalid @enderror"
                                   placeholder="Enter product name"
                                   required>

                            @error('name')
                                <span class="text-danger product-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="product-label">Price ($)</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light">$</span>
                                        </div>

                                        <input type="number"
                                               name="price"
                                               value="{{ old('price', $product->price) }}"
                                               min="0"
                                               step="0.01"
                                               class="form-control product-input @error('price') is-invalid @enderror"
                                               required>
                                    </div>

                                    @error('price')
                                        <span class="text-danger product-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="product-label">Stock Quantity</label>

                                    <input type="number"
                                           name="stock"
                                           value="{{ old('stock', $product->stock) }}"
                                           min="0"
                                           class="form-control product-input @error('stock') is-invalid @enderror"
                                           required>

                                    @error('stock')
                                        <span class="text-danger product-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="form-group mb-4">
                            <label class="product-label">Category</label>

                            <select name="category_id"
                                    class="form-control product-input @error('category_id') is-invalid @enderror"
                                    required>

                                <option value="">Select a category</option>

                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('category_id')
                                <span class="text-danger product-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    {{-- Image Management --}}
                    <div class="col-md-4">

                        <div class="form-group mb-4">

                            <label class="product-label">Current Product Image</label>

                            <div class="border rounded p-3 text-center">

                                @php
                                    $imagePath = $product->image;
                                
                                    $imagePath = preg_replace('#^(public/|storage/)#', '', $imagePath);
                                @endphp
                                
                                <img src="{{ asset('storage/' . $imagePath) }}"
                                     alt="{{ $product->name }}"
                                     class="rounded shadow"
                                     style="width: 200px; height: 200px; object-fit: cover;">

                                <p class="font-weight-bold text-dark mb-1">
                                    Current Image
                                </p>

                                <small class="text-muted">
                                    Your existing product image.
                                </small>

                            </div>

                        </div>

                        <div class="form-group mb-4">

                            <label class="product-label">Change Product Image</label>

                            <input type="file"
                                   name="image"
                                   accept="image/*"
                                   class="form-control @error('image') is-invalid @enderror">

                            @error('image')
                                <span class="text-danger product-error">{{ $message }}</span>
                            @enderror

                            <small class="product-hint">
                                Leave empty to keep the current image.
                            </small>

                        </div>

                    </div>

                </div>

            </div>

            <div class="product-card-header d-flex justify-content-end align-items-center">

                <div class="product-actions">

                    <a href="{{ route('admin.products.show', $product) }}"
                       class="btn btn-light border product-btn">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary product-btn">
                        <i class="fas fa-save mr-1"></i> Update Product
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@stop
