@extends('layouts.app')

@section('content')

@push('styles')
    <link  rel="stylesheet" href="{{ asset('css/category.css')}}">
@endpush

@php
    use Illuminate\Support\Facades\Storage;
@endphp


<section class="category-page py-5">

    <div class="container">

        {{-- Category Header --}}
        <div class="category-header mb-5">

            <div>
                <h1>{{ $category->name }}</h1>

                <p>
                    Explore our latest {{ strtolower($category->name) }}
                    collection.
                </p>
            </div>

            <div class="products-count">
                {{ $products->total() }} Products
            </div>

        </div>


        <div class="row g-5">


            {{-- ================= FILTER SIDEBAR ================= --}}
            <div class="col-lg-3 filter-column" id="filterColumn">

                <form method="GET">

                    <div class="filter-sidebar">

                       <div class="filter-title desktop-filter-title">
                            <h5>Filters</h5>            
                        </div>            
                                    
                        <div class="mobile-filter-header">            
                            <h5>Filters</h5>            
                                    
                            <button            
                                type="button"            
                                class="mobile-filter-close"            
                                onclick="toggleFilters()"            
                            >            
                                <i class="bi bi-x-lg"></i>            
                            </button>            
                        </div>            

                        {{-- Size --}}
                        <div class="filter-group">

                            <div class="filter-group-title">
                                <span>Size</span>
                            </div>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>Small</span>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>Medium</span>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>Large</span>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>XL</span>
                            </label>

                        </div>


                        {{-- Color --}}
                        <div class="filter-group">

                            <div class="filter-group-title">
                                <span>Color</span>
                            </div>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>Black</span>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>White</span>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>Gray</span>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>Blue</span>
                            </label>

                        </div>


                        {{-- Availability --}}
                        <div class="filter-group">

                            <div class="filter-group-title">
                                <span>Availability</span>
                            </div>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>In Stock</span>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox">
                                <span>Out of Stock</span>
                            </label>

                        </div>


                        {{-- Price --}}
                        <div class="filter-group">

                            <div class="filter-group-title">
                                <span>Price</span>
                            </div>

                            <div class="price-inputs">

                                <input
                                    type="number"
                                    name="min_price"
                                    placeholder="Min"
                                    value="{{ request('min_price') }}"
                                >

                                <span>—</span>

                                <input
                                    type="number"
                                    name="max_price"
                                    placeholder="Max"
                                    value="{{ request('max_price') }}"
                                >

                            </div>

                            <small class="price-note">
                                The highest price is 1,000 EGP
                            </small>

                        </div>


                        {{-- Apply --}}
                        <button type="submit" class="filter-apply-btn">
                            Apply Filters
                        </button>


                        {{-- Clear --}}
                        @if(request('min_price') || request('max_price'))

                            <a
                                href="{{ url()->current() }}"
                                class="clear-filters"
                            >
                                Clear Filters
                            </a>

                        @endif

                    </div>

                </form>

            </div>



            {{-- ================= PRODUCTS ================= --}}
            <div class="col-lg-9">


               {{-- Products Top Bar --}}
<div class="products-toolbar mb-4">

    {{-- Mobile Filters Button --}}
    <button
        type="button"
        class="mobile-filter-btn"
        onclick="toggleFilters()"
    >
        <i class="bi bi-sliders"></i>
        Filters
    </button>

    <div class="products-total">
        {{ $products->total() }} Products
    </div>

    <form method="GET" class="sort-form">

        {{-- Preserve Price Filters --}}
        <input
            type="hidden"
            name="min_price"
            value="{{ request('min_price') }}"
        >

        <input
            type="hidden"
            name="max_price"
            value="{{ request('max_price') }}"
        >

        <select
            name="sort"
            class="sort-select"
            onchange="this.form.submit()"
        >
            <option value="">
                Sort By
            </option>

            <option
                value="price_asc"
                {{ request('sort') == 'price_asc' ? 'selected' : '' }}
            >
                Price Low → High
            </option>

            <option
                value="price_desc"
                {{ request('sort') == 'price_desc' ? 'selected' : '' }}
            >
                Price High → Low
            </option>
        </select>

    </form>

</div>


                {{-- Products Grid --}}
                <div class="row g-4">

                    @forelse ($products as $product)

                        <div class="col-6 col-md-4">

                            <div class="urban-product-card">

                                {{-- Wishlist --}}
                                <form
                                    action="{{ route('wishlist.add', $product->id) }}"
                                    method="POST"
                                    class="wishlist-form"
                                    onclick="event.stopPropagation();"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="wishlist-btn"
                                    >
                                        <i class="bi bi-heart"></i>
                                    </button>

                                </form>


                                {{-- Product --}}
                                <a
                                    href="{{ route('product.show', [
                                        'category' => $product->category->slug,
                                        'product'  => $product->slug
                                    ]) }}"
                                    class="product-link"
                                >

                                    {{-- <div class="urban-product-image">

                                        <img
                                            src="{{ asset($product->image) }}"
                                            alt="{{ $product->name }}"
                                            loading="lazy"
                                        >
                                    
                                        <div class="product-image-overlay">
                                            <span>View Product</span>
                                        </div>
                                    
                                    </div> --}}

                                    <div class="urban-product-image">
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
                                    <div class="product-image-overlay">
                                            <span>View Product</span>
                                        </div>
                                </div>


                                    <div class="urban-product-info">

                                        <h6>
                                            {{ $product->name }}
                                        </h6>

                                        <p>
                                            {{ number_format($product->price, 2) }}
                                            EGP
                                        </p>

                                    </div>

                                </a>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="empty-products">

                                <i class="bi bi-bag"></i>

                                <h4>No products found</h4>

                                <p>
                                    Try adjusting your filters.
                                </p>

                                <a
                                    href="{{ url()->current() }}"
                                    class="btn btn-dark"
                                >
                                    Clear Filters
                                </a>

                            </div>

                        </div>

                    @endforelse

                </div>



                {{-- Pagination --}}
                <div class="category-pagination mt-5">

                    {{ $products->appends(request()->query())->links() }}

                </div>

            </div>

        </div>

    </div>

</section>
@push('scripts')
<script>
    function toggleFilters() {
        const filterColumn = document.getElementById('filterColumn');

        if (!filterColumn) {
            return;
        }

        filterColumn.classList.toggle('mobile-open');
    }
</script>
@endpush
@endsection

