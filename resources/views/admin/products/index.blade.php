@extends('adminlte::page')

@section('title', 'Products')

@section('content_header')
    <h1 class="fw-bold mb-4">📦 Products</h1>
@stop

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <form class="d-flex">
        <input type="text" name="search"
               value="{{ request('search') }}"
               class="form-control me-2"
               placeholder="Search product...">

        <button class="btn btn-dark">Search</button>
    </form>
        <a href="{{ route('admin.products.index') }}"><h4 class="mb-0">All Products</h4></a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            ➕ Add Product
        </a>
    </div>

    <div class="card-body p-0">

        <table class="table table-hover align-middle mb-0 text-center">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="fw-bold">#{{ $product->id }}</td>

                    <td>
                        <img src="{{ asset($product->image) }}" 
                             class="rounded shadow-sm"
                             style="width:50px;height:50px;object-fit:cover">
                    </td>

                    <td class="fw-bold">{{ $product->name }}</td>

                    <td class="text-success fw-bold">${{ $product->price }}</td>

                    <td>
                        <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $product->stock }}
                        </span>
                    </td>

                    <td>{{ $product->category->name ?? '-' }}</td>

                    <td>
                        <a href="{{ route('admin.products.show',$product) }}" 
                           class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>

                        <a href="{{ route('admin.products.edit',$product) }}" 
                           class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>

                        <form action="{{ route('admin.products.destroy',$product) }}" 
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this product?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-muted py-4">No products found</td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

    <div class="card-footer">
        {{ $products->links('pagination::bootstrap-4') }}
    </div>

</div>

@stop