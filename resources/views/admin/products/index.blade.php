
@extends('adminlte::page')

@section('title', 'Products')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@stop

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content_header')
    <div class="products-heading">
        <div>
            <span class="products-eyebrow">URBANWEAR / CATALOG</span>
            <h1>Products</h1>
            <p>Manage your products, prices and inventory.</p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="add-product-btn">
            <i class="fas fa-plus"></i>
            Add Product
        </a>
    </div>
@stop

@section('content')

{{-- Search & Catalog --}}
<div class="products-toolbar">
    <form action="{{ route('admin.products.index') }}"
          method="GET"
          class="products-search">

        <i class="fas fa-search search-icon"></i>

        <input type="search"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search by product name..."
               aria-label="Search products">

        @if(request('search'))
            <a href="{{ route('admin.products.index') }}"
               class="clear-search"
               aria-label="Clear search">
                <i class="fas fa-times"></i>
            </a>
        @endif

        <button type="submit">Search</button>
    </form>

    <div class="catalog-label">
        <i class="fas fa-boxes"></i>
        Product Catalog
    </div>
</div>


{{-- Products Table --}}
<div class="products-card">

    <div class="products-card-header">
        <div>
            <h5>All Products</h5>
            <p>
                @if(request('search'))
                    Search results for "{{ request('search') }}"
                @else
                    Manage your store inventory
                @endif
            </p>
        </div>

        <span class="catalog-badge">
            {{ $products->total() }} products
        </span>
    </div>

    <div class="table-responsive">
        <table class="table products-table mb-0">

            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        {{-- Product --}}
                        <td>
                            <div class="product-info">

                                <div class="product-image">
                                    @if($product->image)
                                        @php
                                            $imagePath = $product->image;
                                        
                                            $imagePath = preg_replace('#^(public/|storage/)#', '', $imagePath);
                                        @endphp
                                        
                                        <img src="{{ asset('storage/' . $imagePath) }}"
                                             alt="{{ $product->name }}"
                                             class="rounded shadow"
                                             style=" object-fit: cover;">
                                    @else
                                        <i class="fas fa-image"></i>
                                    @endif
                                </div>

                                <div class="product-details">
                                    <strong>{{ $product->name }}</strong>
                                    <small>SKU #{{ $product->id }}</small>
                                </div>

                            </div>
                        </td>

                        {{-- Price --}}
                        <td>
                            <strong class="product-price">
                                {{ number_format($product->price, 2) }} EGP
                            </strong>
                        </td>

                        {{-- Stock --}}
                        <td>
                            @php
                                $stock = (int) $product->stock;
                            @endphp

                            @if($stock <= 0)
                                <span class="stock-badge out">
                                    <span></span>
                                    Out of stock
                                </span>
                            @elseif($stock <= 5)
                                <span class="stock-badge low">
                                    <span></span>
                                    Low · {{ $stock }}
                                </span>
                            @else
                                <span class="stock-badge in">
                                    <span></span>
                                    {{ $stock }} in stock
                                </span>
                            @endif
                        </td>

                        {{-- Category --}}
                        <td>
                            <span class="category-label">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="product-actions">

                                <a href="{{ route('admin.products.show', $product) }}"
                                   class="action-btn view"
                                   title="View product"
                                   aria-label="View product">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="action-btn edit"
                                   title="Edit product"
                                   aria-label="Edit product">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.products.destroy', $product) }}"
                                      method="POST"
                                      class="delete-product-form">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn delete"
                                            title="Delete product"
                                            aria-label="Delete product"
                                            onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5">
                            <div class="products-empty">
                                <div class="empty-icon">
                                    <i class="fas fa-box-open"></i>
                                </div>

                                <h5>
                                    {{ request('search') ? 'No matching products' : 'No products yet' }}
                                </h5>

                                <p>
                                    {{ request('search')
                                        ? 'Try another product name.'
                                        : 'Add your first product to get started.' }}
                                </p>

                                @if(request('search'))
                                    <a href="{{ route('admin.products.index') }}">
                                        Clear search
                                    </a>
                                @else
                                    <a href="{{ route('admin.products.create') }}"
                                       class="add-product-btn">
                                        <i class="fas fa-plus"></i>
                                        Add Product
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
        <div class="products-pagination">
            <div class="pagination-info">
                Showing {{ $products->firstItem() ?? 0 }}
                – {{ $products->lastItem() ?? 0 }}
                of {{ $products->total() }} products
            </div>

            {{ $products->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    @endif

</div>

@stop
