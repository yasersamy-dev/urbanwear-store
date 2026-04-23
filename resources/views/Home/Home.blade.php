@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="hero-box">

        <img src="{{ asset('storage/products/pexels-amina-filkins-5559986.jpg') }}" class="hero-img">

        <div class="hero-overlay">

            <h6 class="hero-title">Elevate Your Style This Season</h6>

            <p class="hero-sub">
                Discover premium streetwear designed for comfort and confidence.
            </p>

            
            <div class="hero-features">
                <span>🚚 Free Shipping over 500 EGP</span>
                 {{--<span>🔥 New Collection</span>
                <span>💸 Limited Sale</span>
            </div> --}}

            <a href="#products" class="btn hero-btn mt-4">
                Shop Now →
            </a>

        </div>

    </div>
</section>


<!-- PRODUCTS -->
@foreach ($categories as $category)
<section class="py-5 {{ $loop->even ? 'bg-light' : '' }}" id="products">
    <div class="container-fluid px-4">

        <a class="nav-link text-center" href="{{ route('category.show', $category->slug) }}">
            <h2 class="section-title">{{ $category->name }}</h2>
        </a>

        <div class="row g-4 justify-content-center">

            @foreach ($category->products as $product)
            <div class="col-6 col-md-3 d-flex">

                <div class="product-item w-100 position-relative">

                    <!-- Wishlist -->
                    <form action="{{ route('wishlist.add', $product->id) }}"
                          method="POST"
                          class="wishlist-form position-absolute top-0 end-0 m-2">
                        @csrf
                        <button type="submit"
                                class="btn btn-light rounded-circle p-2 shadow-sm"
                                onclick="event.preventDefault(); event.stopPropagation(); this.closest('form').submit();">
                            <i class="bi bi-heart"></i>
                        </button>
                    </form>

                    <!-- Product Link -->
                    <a href="{{ route('product.show', [
                        'category' => $product->category->slug,
                        'product'  => $product->slug
                    ]) }}">

                        <div class="product-image">
                            <img
                                src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/300x350' }}"
                                alt="{{ $product->name }}" loading="lazy"
                            >
                        </div>

                        <h5 class="product-title">{{ $product->name }}</h5>

                        <p class="product-price">
                            {{ $product->price }} <span>EGP</span>
                        </p>

                    </a>

                    <!-- Add To Cart -->
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                        @csrf
                        <button class="btn btn-dark w-100">
                            <i class="bi bi-cart-plus"></i> Add To Cart
                        </button>
                    </form>

                </div>

            </div>
            @endforeach

        </div>
    </div>
</section>
@endforeach

@endsection