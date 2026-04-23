@extends('layouts.app')

@section('content')
<section class="py-5">
    <div class="container">

        <div class="row">

            <div class="col-lg-3 mb-4">
                <form method="GET">
                    <div class="card p-3 mb-3">
                        <h5 class="mb-3">Filter</h5>

                        <label>Min Price</label>
                        <input type="number" name="min_price" class="form-control mb-2" value="{{ request('min_price') }}">

                        <label>Max Price</label>
                        <input type="number" name="max_price" class="form-control mb-3" value="{{ request('max_price') }}">

                        <button class="btn btn-dark w-100">Apply</button>
                    </div>
                </form>
            </div>

            <div class="col-lg-9">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4>{{ $category->name }}</h4>

                    <form method="GET">
                        <select name="sort" class="form-select" onchange="this.form.submit()">
                            <option value="">Sort By</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                                Price Low → High
                            </option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                Price High → Low
                            </option>
                        </select>
                    </form>
                </div>

                <div class="row g-4">

                    @foreach ($products as $product)

                    <div class="col-md-4 col-lg-3">
                        <div class="product-card position-relative">

                            <!--  Wishlist -->
                            <form action="{{ route('wishlist.add', $product->id) }}"
                                  method="POST"
                                  class="wishlist-form position-absolute top-0 end-0 m-2"
                                  onclick="event.stopPropagation();">
                                @csrf
                                <button class="btn btn-light rounded-circle p-2">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </form>

                            <a href="{{ route('product.show', [
                                'category' => $product->category->slug,
                                'product'  => $product->slug
                            ]) }}" class="text-decoration-none text-dark">

                                <div class="product-image">
                                    <img src="{{ asset($product->image) }}" class="img-fluid">
                                </div>

                                <div class="product-info mt-2">
                                    <h6 class="mb-1">{{ $product->name }}</h6>
                                    <p class="text-muted mb-0">{{ $product->price }} EGP</p>
                                </div>

                            </a>
                        </div>
                    </div>

                    @endforeach

                </div>

                <div class="mt-4">
                    {{ $products->links() }}
                </div>

            </div>

        </div>

    </div>
</section>
@endsection 