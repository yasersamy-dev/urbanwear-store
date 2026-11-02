
@extends('adminlte::page')

@section('title', 'Categories')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/categories.css') }}">
@stop

@section('content_header')
    <div class="categories-heading">
        <div>
            <span class="categories-eyebrow">URBANWEAR / CATALOG</span>
            <h1>Categories</h1>
            <p>Organize your catalog and manage product categories.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="add-category-btn">
            <i class="fas fa-plus"></i>
            Add Category
        </a>
    </div>
@stop

@section('content')

{{-- Overview --}}
<div class="category-overview">

    <div class="category-overview-card">
        <div class="overview-icon blue">
            <i class="fas fa-layer-group"></i>
        </div>

        <div>
            <span>Total Categories</span>
            <h3>{{ $categories->total() }}</h3>
            <small>Categories in your catalog</small>
        </div>
    </div>

    <div class="category-overview-card">
        <div class="overview-icon green">
            <i class="fas fa-box-open"></i>
        </div>

        <div>
            <span>Categories With Products</span>
            <h3>{{ $categories->getCollection()->where('products_count', '>', 0)->count() }}</h3>
            <small>With products on this page</small>
        </div>
    </div>

</div>


{{-- Search --}}
<div class="categories-toolbar">

    <form action="{{ route('admin.categories.index') }}"
          method="GET"
          class="categories-search">

        <i class="fas fa-search"></i>

        <input type="search"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search categories by name or slug..."
               aria-label="Search categories">

        @if(request('search'))
            <a href="{{ route('admin.categories.index') }}"
               class="clear-search"
               aria-label="Clear search">
                <i class="fas fa-times"></i>
            </a>
        @endif

        <button type="submit">Search</button>
    </form>

    <span class="categories-hint">
        <i class="fas fa-info-circle"></i>
        Manage your catalog structure
    </span>

</div>


{{-- Categories Table --}}
<div class="categories-card">

    <div class="categories-card-header">
        <div>
            <h5>All Categories</h5>
            <p>
                @if(request('search'))
                    Results for "{{ request('search') }}"
                @else
                    View and manage your store categories
                @endif
            </p>
        </div>

        <span class="categories-count">
            {{ $categories->total() }} categories
        </span>
    </div>

    <div class="table-responsive">
        <table class="table categories-table mb-0">

            <thead>
                <tr>
                    <th>Category</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $cat)

                    <tr>
                        <td>
                            <div class="category-info">
                                <div class="category-avatar">
                                    <i class="fas fa-tag"></i>
                                </div>

                                <div>
                                    <strong>{{ $cat->name }}</strong>
                                    <small>Category #{{ $cat->id }}</small>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="category-slug">
                                {{ $cat->slug }}
                            </span>
                        </td>

                        <td>
                            @if($cat->products_count > 0)
                                <span class="category-products active">
                                    <i class="fas fa-box"></i>
                                    {{ $cat->products_count }}
                                    {{ $cat->products_count == 1 ? 'Product' : 'Products' }}
                                </span>
                            @else
                                <span class="category-products empty">
                                    <i class="fas fa-box-open"></i>
                                    No products
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="category-actions">

                                <a href="{{ route('admin.categories.edit', $cat) }}"
                                   class="category-action edit"
                                   title="Edit category"
                                   aria-label="Edit category">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.categories.destroy', $cat) }}"
                                      method="POST"
                                      class="category-delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="category-action delete"
                                            title="Delete category"
                                            aria-label="Delete category"
                                            onclick="return confirm('Are you sure you want to delete this category?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="4">
                            <div class="categories-empty">
                                <div class="empty-icon">
                                    <i class="fas fa-tags"></i>
                                </div>

                                <h5>
                                    {{ request('search') ? 'No matching categories' : 'No categories yet' }}
                                </h5>

                                <p>
                                    {{ request('search')
                                        ? 'Try a different name or slug.'
                                        : 'Create your first category to organize your products.' }}
                                </p>

                                @if(request('search'))
                                    <a href="{{ route('admin.categories.index') }}">
                                        Clear search
                                    </a>
                                @else
                                    <a href="{{ route('admin.categories.create') }}"
                                       class="add-category-btn">
                                        <i class="fas fa-plus"></i>
                                        Add Category
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    @if($categories->hasPages())
        <div class="categories-pagination">
            <span>
                Showing {{ $categories->firstItem() ?? 0 }}
                – {{ $categories->lastItem() ?? 0 }}
                of {{ $categories->total() }} categories
            </span>

            {{ $categories->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    @endif

</div>

@stop
