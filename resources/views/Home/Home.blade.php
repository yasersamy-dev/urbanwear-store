@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')


<!-- HERO -->
<section class="hero">
    <div class="hero-box">

        <img
            src="{{ asset('storage/products/ChatGPT Image Aug 24, 2026, 02_58_42 AM.png') }}"
            class="hero-img"
            alt="UrbanWear Collection"
        >

        <div class="hero-overlay">

            <span class="hero-badge">NEW COLLECTION</span>

            <h1 class="hero-title">
                Your Style
                <br>
                This <span>Season</span>
            </h1>

            <p class="hero-sub">
                Discover premium streetwear designed
                for comfort, quality and confidence.
            </p>

            <div class="hero-actions">

                <a href="#shop" class="hero-btn">
                    ← &nbsp; Shop Now
                </a>

                <a href="#products" class="hero-secondary-btn">
                    <span class="play-icon">▶</span>
                    Explore Collection
                </a>

            </div>

            <div class="hero-features">

                <div class="hero-feature">
                    <span class="feature-icon">🚚</span>
                    <div>
                        <strong>Free Shipping</strong>
                        <small>Orders over 500 EGP</small>
                    </div>
                </div>

                <div class="hero-feature">
                    <span class="feature-icon">⚙</span>
                    <div>
                        <strong>Premium Quality</strong>
                        <small>100% Quality Products</small>
                    </div>
                </div>

                <div class="hero-feature">
                    <span class="feature-icon">↻</span>
                    <div>
                        <strong>Easy Returns</strong>
                        <small>Within 14 days</small>
                    </div>
                </div>

            </div>

        </div>

        <div class="hero-discount">
            <small>UP TO</small>
            <strong>30%</strong>
            <span>OFF</span>
        </div>

    </div>
</section>

<!-- SHOP BY CATEGORY -->

<section class="category-showcase">

    <div class="container">

        <div class="category-heading text-center">

            <span class="category-subtitle">
                EXPLORE OUR COLLECTION
            </span>

            <h2 class="section-main-title">
                Shop By Category
            </h2>

        </div>


        <div class="category-grid">

            @foreach ($categories as $category)

                

                 <a href="{{ route('category.show', ['category' => $category->slug]) }}"
                     class="category-card">

        @if ($category->image)

            <img
                src="{{ asset($category->image) }}"
                alt="{{ $category->name }}"
                loading="lazy"
            >

        @else

            <div class="category-placeholder"></div>

        @endif


                    <div class="category-overlay"></div>


                    <div class="category-content">

                        <h3>
                            {{ $category->name }}
                        </h3>

                        <span class="category-btn">
                            Shop Now
                            <i class="bi bi-arrow-right"></i>
                        </span>

                    </div>

                </a>

            @endforeach

        </div>

    </div>

</section>

<!-- FEATURED PRODUCTS -->

<section class="featured-section">

    <div class="container">

        <div class="featured-heading text-center">

            <span class="featured-subtitle">
                OUR BEST PICKS
            </span>

            <h2 class="section-main-title">
                Featured Products
            </h2>

            <p>
                Discover our most popular styles and latest picks.
            </p>

        </div>


        <div class="row g-4">

            @foreach ($featuredProducts as $product)

                <div class="col-6 col-md-3 d-flex">

                    <div class="featured-card w-100">

                        {{-- Badge --}}
                        @if ($loop->first)
                            <span class="featured-badge">
                                NEW
                            </span>
                        @elseif ($loop->index == 1)
                            <span class="featured-badge">
                                BEST SELLER
                            </span>
                        @endif


                        {{-- Wishlist --}}

                        <form
                            action="{{ route('wishlist.add', $product->id) }}"
                            method="POST"
                            class="featured-wishlist"
                        >

                            @csrf

                            <button type="submit">
                                <i class="bi bi-heart"></i>
                            </button>

                        </form>


                        {{-- Image --}}

                        <a href="{{ route('product.show', [
                            'category' => $product->category->slug,
                            'product' => $product->slug
                        ]) }}">

                            <div class="featured-image">

                                @if($product->image)
                                        @php
                                            $imagePath = $product->image;
                                        
                                            $imagePath = preg_replace('#^(public/|storage/)#', '', $imagePath);
                                        @endphp
                                        
                                        <img src="{{ asset('storage/' . $imagePath) }}"
                                             alt="{{ $product->name }}"
                                             class="rounded shadow"
                                             >
                                    @else
                                        <i class="fas fa-image"></i>
                                    @endif

                            </div>


                            {{-- Info --}}

                            <div class="featured-info">

                                <h3>
                                    {{ $product->name }}
                                </h3>

                                <p class="featured-price">
                                    {{ number_format($product->price, 2) }}
                                    <span>EGP</span>
                                </p>

                            </div>

                        </a>


                        {{-- Cart --}}

                        <form
                            action="{{ route('cart.add', $product->id) }}"
                            method="POST"
                            class="featured-cart"
                        >

                            @csrf

                            <button type="submit">

                                <i class="bi bi-cart-plus"></i>

                                Add To Cart

                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        </div>


        <div class="featured-view-all">

            <a href="#products">
                View All Products
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


{{-- PROMOTIONAL BANNER --}}
<section class="promo-section">
    <div class="container-fluid px-4">

        <div class="promo-banner">

            <div class="promo-content">

                <span class="promo-badge">
                    LIMITED TIME OFFER
                </span>

                <h2 class="promo-title">
                    Upgrade Your
                    <br>
                    <span>Streetwear Style</span>
                </h2>

                <p class="promo-text">
                    Get up to 30% off selected UrbanWear
                    pieces. Don't miss your chance.
                </p>

                <a href="#products" class="promo-btn">
                    Shop Sale
                    <span>→</span>
                </a>

            </div>

            <div class="promo-image">
                <img
                    src="{{ asset('storage/products/pexels-hikaique-53754.jpg') }}"
                    alt="UrbanWear Sale"
                    loading="lazy"
                >
            </div>

        </div>

    </div>
</section>

{{-- =========================
    NEWSLETTER
========================= --}}

<section class="newsletter-section">

    <div class="container">

        <div class="newsletter-box">

            <div class="newsletter-content">

                <span class="newsletter-subtitle">
                    STAY IN THE LOOP
                </span>

                <h2 class="newsletter-title">
                    Join The
                    <span>UrbanWear</span>
                    Community
                </h2>

                <p class="newsletter-text">
                    Subscribe to get updates about new collections,
                    exclusive offers and special discounts.
                </p>

                <form class="newsletter-form">

                    <input
                        type="email"
                        placeholder="Enter your email address"
                        required
                    >

                    <button type="submit">
                        Subscribe
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

                <small class="newsletter-note">
                    No spam. Unsubscribe anytime.
                </small>

            </div>

        </div>

    </div>

</section>
@endsection