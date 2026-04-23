@extends('adminlte::page')

@section('title', 'Categories')

@section('content_header')
    <h1 class="fw-bold mb-4">🏷 Categories</h1>
@stop

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header d-flex justify-content-between bg-white">
        <h4 class="mb-0">All Categories</h4>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            ➕ Add Category
        </a>
    </div>

    <div class="card-body p-0">

        <table class="table table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td class="fw-bold">#{{ $cat->id }}</td>
                    <td class="fw-bold">{{ $cat->name }}</td>
                    <td class="text-muted">{{ $cat->slug }}</td>
                    <td>
                    <span class="badge 
                        {{ $cat->products_count > 0 ? 'bg-success' : 'bg-secondary' }}">
                        {{ $cat->products_count }}
                    </span>
                    </td>

                    <td>
                        <a href="{{ route('admin.categories.edit',$cat) }}" 
                           class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>

                        <form action="{{ route('admin.categories.destroy',$cat) }}" 
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this category?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-muted py-4">No categories</td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

    <div class="card-footer">
        {{ $categories->links('pagination::bootstrap-4') }}
    </div>

</div>

@stop