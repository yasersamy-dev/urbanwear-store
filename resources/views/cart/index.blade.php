@extends('layouts.app')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endpush

<section class="cart-page">

    <div class="container">

        {{-- Cart Header --}}
        <div class="cart-header">
            <div>
                <span class="cart-label">YOUR SHOPPING BAG</span>
                <h1>Shopping Cart</h1>

                @if(count($cart))
                    <p>{{ count($cart) }} {{ count($cart) == 1 ? 'item' : 'items' }} in your cart</p>
                @endif
            </div>

            <a href="{{ url('/') }}" class="continue-shopping">
                <i class="bi bi-arrow-left"></i>
                Continue Shopping
            </a>
        </div>


        @if(count($cart))

            @php $total = 0; @endphp

            <div class="cart-layout">

                {{-- ================= CART ITEMS ================= --}}
                <div class="cart-items">

                    <div class="cart-items-header">
                        <span>PRODUCT</span>
                        <span>TOTAL</span>
                    </div>


                    <div id="cart-body">

                        @foreach($cart as $id => $item)

                            @php
                                $itemTotal = $item['price'] * $item['quantity'];
                                $total += $itemTotal;
                            @endphp

                            <div class="cart-item" id="row-{{ $id }}">

                                {{-- Product --}}
                                <div class="cart-product">

                                    <div class="cart-product-image">
                                        <img
                                            src="{{ $item['image'] ? asset($item['image']) : 'https://via.placeholder.com/150' }}"
                                            alt="{{ $item['name'] }}"
                                        >
                                    </div>

                                    <div class="cart-product-info">

                                        <h3>{{ $item['name'] }}</h3>

                                        <span class="product-price">
                                            {{ number_format($item['price'], 2) }} EGP
                                        </span>

                                        <button
                                            type="button"
                                            onclick="removeItem({{ $id }})"
                                            class="remove-item"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            Remove
                                        </button>

                                    </div>

                                </div>


                                {{-- Quantity --}}
                                <div class="quantity-wrapper">

                                    <span class="quantity-label">Quantity</span>

                                    <div class="quantity-control">

                                        <button
                                            type="button"
                                            onclick="changeQty({{ $id }}, -1)"
                                        >
                                            −
                                        </button>

                                        <input
                                            id="qty-{{ $id }}"
                                            type="text"
                                            value="{{ $item['quantity'] }}"
                                            readonly
                                        >

                                        <button
                                            type="button"
                                            onclick="changeQty({{ $id }}, 1)"
                                        >
                                            +
                                        </button>

                                    </div>

                                </div>


                                {{-- Item Total --}}
                                <div class="item-total">
                                    <span>Item Total</span>

                                    <strong id="item-total-{{ $id }}">
                                        {{ number_format($itemTotal, 2) }} EGP
                                    </strong>
                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>


                {{-- ================= ORDER SUMMARY ================= --}}
                <aside class="order-summary">

                    <div class="summary-header">
                        <h2>Order Summary</h2>
                    </div>


                    <div class="summary-row">
                        <span>Subtotal</span>

                        <strong id="cart-total">
                            {{ number_format($total, 2) }} EGP
                        </strong>
                    </div>


                    <div class="summary-row">
                        <span>Shipping</span>

                        <span class="free-shipping">
                            Free
                        </span>
                    </div>


                    <div class="summary-divider"></div>


                    <div class="summary-total">
                        <span>Total</span>

                        <strong>
                            {{ number_format($total, 2) }} EGP
                        </strong>
                    </div>


                    <a
                        href="{{ route('checkout.index') }}"
                        class="checkout-btn"
                    >
                        Proceed to Checkout
                        <i class="bi bi-arrow-right"></i>
                    </a>


                    <a href="{{ url('/') }}" class="summary-continue">
                        Continue Shopping
                    </a>


                    <div class="secure-checkout">

                        <i class="bi bi-shield-check"></i>

                        <div>
                            <strong>Secure Checkout</strong>
                            <span>Your information is protected</span>
                        </div>

                    </div>

                </aside>

            </div>


        @else

            {{-- ================= EMPTY CART ================= --}}
            <div class="empty-cart">

                <div class="empty-cart-icon">
                    <i class="bi bi-bag"></i>
                </div>

                <h2>Your Cart is Empty</h2>

                <p>
                    Looks like you haven't added anything to your cart yet.
                </p>

                <a href="{{ url('/') }}" class="shop-now-btn">
                    Start Shopping
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        @endif

    </div>

</section>


<script>

function changeQty(id, change) {

    let input = document.getElementById('qty-' + id);

    let qty = parseInt(input.value) + change;

    if (qty < 1) {
        qty = 1;
    }

    input.value = qty;

    fetch(`/cart/update/${id}`, {
        method: 'POST',

        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },

        body: JSON.stringify({
            quantity: qty
        })
    })
    .then(response => {

        if (!response.ok) {
            throw new Error('Failed to update cart');
        }

        location.reload();

    })
    .catch(error => {
        console.error(error);
    });
}


function removeItem(id) {

    fetch(`/cart/remove/${id}`, {

        method: 'DELETE',

        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }

    })
    .then(response => {

        if (!response.ok) {
            throw new Error('Failed to remove item');
        }

        location.reload();

    })
    .catch(error => {
        console.error(error);
    });

}

</script>

@endsection