@extends('layouts.app')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/order.css')}}">
@endpush

<div class="container py-5">

    <h2 class="mb-4 fw-bold">My Orders</h2>

    @forelse ($orders as $order)

        <div class="order-card mb-4">

            
            <div class="order-header d-flex justify-content-between align-items-center">

                <div>
                    <strong>Order #{{ $order->id }}</strong>
                    <small class="text-muted d-block">
                        {{ $order->created_at->diffForHumans() }}
                    </small>
                </div>

                <span class="order-status status-{{ $order->status ?? 'pending' }}">
                    {{ ucfirst($order->status ?? 'pending') }}
                </span>

            </div>

            
            <div class="order-body">

                <div class="order-total mb-3">
                    Total: <strong>{{ number_format($order->total_price, 2) }} EGP</strong>
                </div>

                
                @foreach ($order->items as $item)

                    <div class="order-item">

                        <div class="item-name">
                            {{ $item->product->name ?? 'Product Deleted' }}
                        </div>

                        <div class="item-qty">
                            x{{ $item->quantity }}
                        </div>

                    </div>

                @endforeach

                
                <div class="mt-3 text-end">
                    <a href="#" class="btn btn-sm btn-dark">
                        View Order
                    </a>
                </div>
                {{-- {{ route('orders.show', $order->id) }} --}}

            </div>

        </div>

    @empty

        <div class="empty-orders text-center py-5">
            <h5>No orders yet 🛍️</h5>
            <p class="text-muted">Start shopping and your orders will appear here</p>
        </div>

    @endforelse

    <div class="custom-pagination mt-4 d-flex justify-content-center">
        {{ $orders->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection