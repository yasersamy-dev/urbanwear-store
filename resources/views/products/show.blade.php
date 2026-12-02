@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/showproduct.css') }}">

@php
    use Illuminate\Support\Facades\Storage;
@endphp

<div class="product-page">

    {{-- =====================================================
         BREADCRUMB
    ====================================================== --}}

    <div class="product-breadcrumb">

        <a href="{{ route('home.index') }}">
            Home
        </a>

        <span>/</span>

        <a href="{{ route('category.show', $product->category->slug) }}">
            {{ $product->category->name }}
        </a>

        <span>/</span>

        <span class="current">
            {{ $product->name }}
        </span>

    </div>


    {{-- =====================================================
         PRODUCT HERO
    ====================================================== --}}

    <div class="product-container">

        {{-- PRODUCT IMAGE --}}
        <div class="product-image">

            <div class="product-image-wrapper">

                @if($product->stock > 0)
                    <span class="product-image-badge">
                        In Stock
                    </span>
                @endif

                {{-- <img
                    src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/700' }}"
                    alt="{{ $product->name }}"
                > --}}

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

        </div>


        {{-- PRODUCT DETAILS --}}
        <div class="product-details">

            {{-- HEADER --}}
            <div class="product-header">

                <h1 class="product-name">
                    {{ $product->name }}
                </h1>


                {{-- WISHLIST --}}
                <form
                    action="{{ route('wishlist.add', $product->id) }}"
                    method="POST"
                    class="wishlist-form"
                >
                    @csrf

                    <button
                        type="submit"
                        class="wishlist-btn"
                        aria-label="Add to wishlist"
                    >
                        <i class="bi bi-heart"></i>
                    </button>

                </form>

            </div>


            {{-- RATING --}}
            <div class="product-rating">

                <span class="rating-stars">
                    ★★★★★
                </span>

                <span class="rating-text">
                    <strong>4.8</strong>
                    · 24 Reviews
                </span>

            </div>


            {{-- PRICE --}}
            <p class="product-price">
                {{ number_format($product->price, 2) }} EGP
            </p>


            {{-- STOCK --}}
            @if($product->stock > 0)

                <div class="stock-status in-stock">
                    <span class="stock-dot"></span>
                    In Stock
                </div>

            @else

                <div class="stock-status out-stock">
                    <span class="stock-dot"></span>
                    Out of Stock
                </div>

            @endif


            <hr class="product-divider">


            {{-- =================================================
                 COLOR
            ================================================== --}}

            <div class="product-section">

                <span class="section-title">
                    Color
                </span>

                <div class="colors">

                    <button
                        type="button"
                        class="color-option red selected"
                        aria-label="Red"
                    >
                        <span></span>
                    </button>

                    <button
                        type="button"
                        class="color-option black"
                        aria-label="Black"
                    >
                        <span></span>
                    </button>

                    <button
                        type="button"
                        class="color-option blue"
                        aria-label="Blue"
                    >
                        <span></span>
                    </button>

                </div>

            </div>


            {{-- =================================================
                 SIZE
            ================================================== --}}

            <div class="product-section">

                <div class="size-heading">

                    <span class="section-title">
                        Size
                    </span>

                    <a href="#" class="size-guide">
                        Size Guide
                    </a>

                </div>


                <div class="sizes">

                    <button type="button" class="size-box">
                        M
                    </button>

                    <button type="button" class="size-box selected">
                        L
                    </button>

                    <button type="button" class="size-box">
                        XL
                    </button>

                    <button type="button" class="size-box">
                        XXL
                    </button>

                </div>

            </div>


            {{-- =================================================
                 CART
            ================================================== --}}

            <form
                action="{{ route('cart.add', $product->id) }}"
                method="POST"
                class="cart-box add-to-cart-form"
            >

                @csrf


                <button
                    type="button"
                    class="qty-btn"
                    onclick="decreaseQty()"
                >
                    −
                </button>


                <input
                    type="number"
                    id="qty"
                    name="quantity"
                    value="1"
                    min="1"
                    max="{{ $product->stock }}"
                    class="qty-input"
                >


                <button
                    type="button"
                    class="qty-btn"
                    onclick="increaseQty()"
                >
                    +
                </button>


                <button
                    type="submit"
                    class="add-cart-btn"
                    {{ $product->stock == 0 ? 'disabled' : '' }}
                >
                    <i class="bi bi-bag-plus me-2"></i>
                    Add to Cart
                </button>

            </form>


            {{-- =================================================
                 BUY NOW
            ================================================== --}}

            <form
                action="{{ route('checkout.buyNow', $product->id) }}"
                method="POST"
            >

                @csrf

                <input
                    type="hidden"
                    name="quantity"
                    id="buy_qty"
                    value="1"
                >


                <button
                    type="submit"
                    class="buy-now-btn"
                    {{ $product->stock == 0 ? 'disabled' : '' }}
                >
                    Buy Now
                </button>

            </form>


            {{-- =================================================
                 TRUST / BENEFITS
            ================================================== --}}

            <div class="product-benefits">

                <div class="benefit-item">

                    <div class="benefit-icon">
                        <i class="bi bi-truck"></i>
                    </div>

                    <div class="benefit-text">

                        <strong>
                            Free Shipping
                        </strong>

                        <span>
                            On orders over 500 EGP
                        </span>

                    </div>

                </div>


                <div class="benefit-item">

                    <div class="benefit-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div class="benefit-text">

                        <strong>
                            Secure Payment
                        </strong>

                        <span>
                            Safe and secure checkout
                        </span>

                    </div>

                </div>


                <div class="benefit-item">

                    <div class="benefit-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>

                    <div class="benefit-text">

                        <strong>
                            Easy Returns
                        </strong>

                        <span>
                            Simple return process
                        </span>

                    </div>

                </div>


                <div class="benefit-item">

                    <div class="benefit-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>

                    <div class="benefit-text">

                        <strong>
                            Flexible Payment
                        </strong>

                        <span>
                            Multiple payment options
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         PRODUCT DESCRIPTION
    ====================================================== --}}

    <section class="product-description">

        <div class="description-header">

            <h2>
                Product Details
            </h2>

            <p>
                Everything you need to know about this product.
            </p>

        </div>


        <div class="description-content">

            @if(!empty($product->description))

                {!! nl2br(e($product->description)) !!}

            @else

                <p>
                    A modern everyday essential designed for comfort,
                    style and effortless everyday wear.
                </p>

            @endif

        </div>

    </section>


    {{-- =====================================================
         RELATED PRODUCTS
    ====================================================== --}}

    <section class="related-section">

        <div class="section-heading">

            <div>

                <h2>
                    Related Products
                </h2>

                <p>
                    You may also like these products.
                </p>

            </div>

        </div>


        <div class="related-grid">

            @foreach($relatedProducts as $item)

                <a
                    href="{{ route('product.show', [$item->category->slug, $item->slug]) }}"
                    class="related-card"
                >

                    <div class="related-image">

                        <img
                            src="{{ $item->image ? asset($item->image) : 'https://via.placeholder.com/400' }}"
                            alt="{{ $item->name }}"
                        >

                        <span class="related-heart">
                            <i class="bi bi-heart"></i>
                        </span>

                    </div>





                    <p class="related-card-name">
                        {{ $item->name }}
                    </p>

                    <p class="related-card-price">
                        {{ number_format($item->price, 2) }} EGP
                    </p>

                </a>

            @endforeach

        </div>

    </section>


    {{-- =====================================================
         REVIEWS
    ====================================================== --}}

    <section class="reviews-section">

        <div class="reviews-header">

            <h2>
                Customer Reviews
            </h2>

            <p>
                See what customers think about this product.
            </p>

        </div>


        {{-- RATING SUMMARY --}}
        <div class="rating-overview">

            <div class="rating-number">

                <strong>
                    4.8
                </strong>

                <div class="stars">
                    ★★★★★
                </div>

                <span>
                    Based on 24 reviews
                </span>

            </div>


            <div>

                <p>
                    <strong>5 ★</strong>
                    &nbsp; Excellent customer feedback
                </p>

                <p>
                    <strong>4 ★</strong>
                    &nbsp; Very good feedback
                </p>

                <p>
                    <strong>3 ★</strong>
                    &nbsp; Average feedback
                </p>

            </div>

        </div>


        {{-- REVIEW 1 --}}
        <div class="review-card">

            <div class="review-top">

                <span class="reviewer-name">
                    Ahmed
                </span>

                <span class="review-stars">
                    ★★★★★
                </span>

            </div>

            <span class="verified-review">
                <i class="bi bi-check-circle-fill"></i>
                Verified Purchase
            </span>

            <p>
                Great quality, I really liked it.
            </p>

        </div>


        {{-- REVIEW 2 --}}
        <div class="review-card">

            <div class="review-top">

                <span class="reviewer-name">
                    Mohamed
                </span>

                <span class="review-stars">
                    ★★★★★
                </span>

            </div>

            <span class="verified-review">
                <i class="bi bi-check-circle-fill"></i>
                Verified Purchase
            </span>

            <p>
                Size is perfect and material is good.
            </p>

        </div>


        {{-- REVIEW 3 --}}
        <div class="review-card">

            <div class="review-top">

                <span class="reviewer-name">
                    Ali
                </span>

                <span class="review-stars">
                    ★★★★☆
                </span>

            </div>

            <span class="verified-review">
                <i class="bi bi-check-circle-fill"></i>
                Verified Purchase
            </span>

            <p>
                Worth the price.
            </p>

        </div>

    </section>

</div>


{{-- =========================================================
     QUANTITY SCRIPT
========================================================= --}}

<script>

    const stock = {{ (int) $product->stock }};


    function syncQuantity() {

        const qty = document.getElementById('qty');
        const buyQty = document.getElementById('buy_qty');

        let value = parseInt(qty.value);

        if (isNaN(value) || value < 1) {
            value = 1;
        }

        if (stock > 0 && value > stock) {
            value = stock;
        }

        qty.value = value;
        buyQty.value = value;
    }


    function increaseQty() {

        const qty = document.getElementById('qty');

        let value = parseInt(qty.value) || 1;

        if (value < stock) {
            value++;
        }

        qty.value = value;

        syncQuantity();
    }


    function decreaseQty() {

        const qty = document.getElementById('qty');

        let value = parseInt(qty.value) || 1;

        if (value > 1) {
            value--;
        }

        qty.value = value;

        syncQuantity();
    }


    document.getElementById('qty').addEventListener('input', function () {
        syncQuantity();
    });


    /* =====================================================
       COLOR SELECTION
    ====================================================== */

    document.querySelectorAll('.color-option').forEach(function (color) {

        color.addEventListener('click', function () {

            document
                .querySelectorAll('.color-option')
                .forEach(function (item) {
                    item.classList.remove('selected');
                });

            this.classList.add('selected');

        });

    });


    /* =====================================================
       SIZE SELECTION
    ====================================================== */

    document.querySelectorAll('.size-box').forEach(function (size) {

        size.addEventListener('click', function () {

            document
                .querySelectorAll('.size-box')
                .forEach(function (item) {
                    item.classList.remove('selected');
                });

            this.classList.add('selected');

        });

    });

</script>

@endsection