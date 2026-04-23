@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="mb-5 text-center fw-bold"> My Wishlist</h2>

    <div class="row g-4">

        @forelse ($products as $product)

            <div class="col-6 col-md-3">

                <div class="card border-0 shadow-sm h-100 position-relative">

                    
                    <form action="{{ route('wishlist.remove', $product->id) }}"
                          method="POST"
                          class="wishlist-form position-absolute top-0 end-0 m-2">
                        @csrf
                        <button class="btn btn-light rounded-circle shadow-sm">
                            <i class="bi bi-x"></i>
                        </button>
                    </form>

                    
                    <a href="{{ route('product.show', [$product->category->slug, $product->slug]) }}">
                        <img src="{{ asset($product->image) }}" class="card-img-top" style="height:220px;object-fit:cover;">
                    </a>

                    
                    <div class="card-body text-center">

                        <h6 class="fw-bold">{{ $product->name }}</h6>
                        <p class="text-muted mb-2">{{ $product->price }} EGP</p>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                            @csrf
                            <button class="btn btn-dark w-100">
                                <i class="bi bi-cart-plus"></i> Add To Cart
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="text-center py-5">
                <h4 class="text-muted"> Your wishlist is empty</h4>
                <a href="{{ route('home.index') }}" class="btn btn-dark mt-3">
                    Continue Shopping
                </a>
            </div>

        @endforelse

    </div>

</div>

@endsection