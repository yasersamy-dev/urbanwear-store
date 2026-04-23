@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/showproduct.css') }}">

<div class="product-page">

    <div class="product-container">

        
        <div class="product-image">
            <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/300' }}">
        </div>

        
        <div class="product-details">

            <h1 class="product-name">{{ $product->name }}</h1>
             <form action="{{ route('wishlist.add', $product->id) }}"method="POST" class="wishlist-form">
                @csrf
                <button class="btn btn-outline-dark">
                    <i class="bi bi-heart"></i>
                </button>
            </form>

            <p class="product-price">{{ $product->price }} EGP</p>

            
            @if($product->stock > 0)
                <span class="in-stock">✔ In Stock</span>
            @else
                <span class="out-stock">❌ Out of Stock</span>
            @endif

            <hr class="product-divider">

           
            <div class="product-section">
                <span class="section-title">Color</span>
                <div class="colors">
                    <span class="color-circle red"></span>
                    <span class="color-circle black"></span>
                    <span class="color-circle blue"></span>
                </div>
            </div>

            
            <div class="product-section">
                <span class="section-title">Size</span>
                <div class="sizes">
                    <span class="size-box">M</span>
                    <span class="size-box">L</span>
                    <span class="size-box">XL</span>
                    <span class="size-box">XXL</span>
                </div>
            </div>

            
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="cart-box  add-to-cart-form">
                @csrf

                <button type="button" class="qty-btn" onclick="decreaseQty()">-</button>

                <input type="text" id="qty" name="quantity" value="1" class="qty-input">

                <button type="button" class="qty-btn" onclick="increaseQty()">+</button>

                <button class="add-cart-btn" {{ $product->stock == 0 ? 'disabled' : '' }}>
                    Add to Cart
                </button>
            </form>

           
            <form action="{{ route('checkout.buyNow', $product->id) }}" method="POST">
                @csrf
                <input type="hidden" name="quantity" id="buy_qty" value="1">

                <button class="buy-now-btn" {{ $product->stock == 0 ? 'disabled' : '' }}>
                    Buy Now
                </button>
            </form>

        </div>
    </div>

   
    <div class="related-section">
        <h3>Related Products</h3>

        <div class="related-grid">
            @foreach($relatedProducts as $item)
            
                <a href="{{ route('product.show', [$item->category->slug, $item->slug]) }}" class="related-card">

                    <img src="{{ $item->image ? asset($item->image) : 'https://via.placeholder.com/200' }}">

                    <p>{{ $item->name }}</p>
                    <span>{{ $item->price }} EGP</span>

                </a>
            @endforeach
        </div>
    </div>

    
    <div class="reviews-section">
    <h3>Customer Reviews</h3>

    <div class="review-card">
        <strong>Ahmed</strong>
        <p>Great quality, I really liked it </p>
    </div>

    <div class="review-card">
        <strong>Mohamed</strong>
        <p>Size is perfect and material is good</p>
    </div>

    <div class="review-card">
        <strong>Ali</strong>
        <p>Worth the price </p>
    </div>
</div>

</div>

@endsection

<script>
function increaseQty() {
    let qty = document.getElementById('qty');
    let buyQty = document.getElementById('buy_qty');

    qty.value = parseInt(qty.value) + 1;
    buyQty.value = qty.value;
}

function decreaseQty() {
    let qty = document.getElementById('qty');
    let buyQty = document.getElementById('buy_qty');

    if (qty.value > 1) {
        qty.value = parseInt(qty.value) - 1;
        buyQty.value = qty.value;
    }
}
</script>