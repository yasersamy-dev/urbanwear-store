
@extends('adminlte::page')

@section('title', 'Create Product')

@section('content')

@include('admin.products._styles')

<div class="product-page">

    <div class="product-header">
        <div>
            <h1><i class="fas fa-plus-circle text-primary mr-2"></i> Add New Product</h1>
            <p>Create and manage a new product in your store.</p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-light product-btn border">
            <i class="fas fa-arrow-left mr-1"></i> Back to Products
        </a>
    </div>

    <form method="POST"
          action="{{ route('admin.products.store') }}"
          enctype="multipart/form-data">

        @csrf

        <div class="product-card">

            <div class="product-card-header">
                <h5><i class="fas fa-box-open text-primary mr-2"></i> Product Information</h5>
            </div>

            <div class="product-card-body">

                <div class="row">

                    <div class="col-md-8">

                        <div class="form-group mb-4">
                            <label class="product-label">Product Name</label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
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
                                               value="{{ old('price') }}"
                                               step="0.01"
                                               min="0"
                                               class="form-control product-input @error('price') is-invalid @enderror"
                                               placeholder="0.00"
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
                                           value="{{ old('stock') }}"
                                           min="0"
                                           class="form-control product-input @error('stock') is-invalid @enderror"
                                           placeholder="Enter quantity"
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
                                        {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('category_id')
                                <span class="text-danger product-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="form-group mb-4">
                            <label class="product-label">Product Image</label>

                            <div class="border rounded p-3 text-center bg-light">

                                <div class="mb-3">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-primary"></i>
                                </div>

                                <p class="font-weight-bold mb-1">Upload Product Image</p>

                                <p class="text-muted small mb-3">
                                    Choose an image from your device.
                                </p>

                                <input type="file"
                                       name="image"
                                       accept="image/*"
                                       class="form-control @error('image') is-invalid @enderror"
                                       required>

                                @error('image')
                                    <span class="text-danger product-error">{{ $message }}</span>
                                @enderror

                            </div>

                            <small class="product-hint">
                                Supported formats depend on your validation rules.
                            </small>
                        </div>

                    </div>

                </div>

            </div>

            <div class="product-card-header d-flex justify-content-end align-items-center flex-wrap">

                <div class="product-actions">
                    <a href="{{ route('admin.products.index') }}"
                       class="btn btn-light border product-btn">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary product-btn">
                        <i class="fas fa-save mr-1"></i> Save Product
                    </button>
                </div>

            </div>

        </div>

    </form>

</div>

@stop
