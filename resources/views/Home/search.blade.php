@extends('layouts.app')

@section('content')

<div class="container mt-5">

    
    <div class="mb-4">
        <h3 class="fw-bold">
            Search Results
        </h3>

        @if(request('search'))
            <p class="text-muted">
                Results for: 
                <span class="fw-semibold">"{{ request('search') }}"</span>
            </p>
        @endif
    </div>

    
    @if($products->count())

        <div class="row g-4">

            @foreach($products as $product)

                <div class="col-md-3">

                    <div class="card h-100 shadow-sm border-0 product-card">

                        <a href="{{ route('product.show', [$product->category->slug, $product->slug]) }}" class="text-decoration-none text-dark">

                          
                            @if(isset($product->image))
                            <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/300x350' }}"
                            alt="{{ $product->name }}" height="150" width="200"
                            class="img-fluid">
                            @endif

                            <div class="card-body">

                                <h6 class="fw-bold mb-2">
                                    {{ $product->name }}
                                </h6>

                                <p class="text-muted small mb-1">
                                    {{ $product->category->name }}
                                </p>

                                <p class="fw-bold text-primary mb-0">
                                    {{ number_format($product->price) }} EGP
                                </p>

                            </div>

                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    @else

      
        <div class="text-center mt-5">

            <h5 class="fw-bold">No products found 😢</h5>

            <p class="text-muted">
                Try searching with another keyword.
            </p>

            <a href="{{ route('home.index') }}" class="btn btn-dark mt-3">
                Back To Home
            </a>

        </div>

    @endif

</div>

@endsection
