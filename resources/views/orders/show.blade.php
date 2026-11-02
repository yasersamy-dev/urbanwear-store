
@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/showOrder.css') }}">
@endpush

@section('content')

@php
    $status = strtolower($order->status ?? 'pending');

    $statusLabels = [
        'pending' => 'Pending',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'completed' => 'Completed',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'failed' => 'Failed',
    ];

    $statusLabel = $statusLabels[$status] ?? ucfirst($status);

    $statusClasses = [
        'pending' => 'warning',
        'processing' => 'info',
        'shipped' => 'primary',
        'completed' => 'success',
        'delivered' => 'success',
        'cancelled' => 'danger',
        'failed' => 'danger',
    ];

    $statusClass = $statusClasses[$status] ?? 'secondary';
@endphp

<div class="container py-5 order-details">

    {{-- Breadcrumb --}}
    <div class="order-breadcrumb mb-4">
        <a href="{{ route('orders.index') }}">My Orders</a>
        <span>/</span>
        <span>Order #{{ $order->id }}</span>
    </div>

    {{-- Header --}}
    <div class="details-header mb-4">
        <div>
            <span class="eyebrow">ORDER DETAILS</span>

            <h1>Order #{{ $order->id }}</h1>

            <p class="text-muted mb-0">
                Placed on
                {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
        </div>

        <span class="status-badge status-{{ $statusClass }}">
            {{ $statusLabel }}
        </span>
    </div>

    {{-- Success / Status Message --}}
    <div class="order-intro mb-4">
        <div class="intro-icon">
            <i class="bi bi-box-seam"></i>
        </div>

        <div>
            <h5>Thanks for your order!</h5>
            <p>
                Here's a summary of your purchase.
                You can review your items and order status below.
            </p>
        </div>
    </div>

    <div class="row g-4">

        {{-- Main Content --}}
        <div class="col-lg-8">

            {{-- Order Items --}}
            <div class="details-card mb-4">

                <div class="card-heading">
                    <div>
                        <h5>Order Items</h5>
                        <p>{{ $order->items->count() }} item types</p>
                    </div>
                </div>

                <div class="product-list">

                    @foreach ($order->items as $item)

                        <div class="product-row">

                            <div class="product-image">
                                @if ($item->product?->image)
                                    <img
                                          src="{{ $item->image ? asset($item->image) : 'https://via.placeholder.com/400' }}"
                                          alt="{{ $item->name }}"
                                    >
                                @else
                                    <div class="image-placeholder">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="product-info">
                                <h6>
                                    {{ $item->product?->name ?? 'Product Deleted' }}
                                </h6>

                                <span>
                                    Quantity: {{ $item->quantity }}
                                </span>
                            </div>

                            <div class="product-price">
                                <strong>
                                    {{ number_format(
                                        $item->price * $item->quantity,
                                        2
                                    ) }} EGP
                                </strong>

                                <small>
                                    {{ number_format($item->price, 2) }} EGP / item
                                </small>
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

            {{-- Order Progress --}}
            <div class="details-card mb-4">

                <div class="card-heading">
                    <div>
                        <h5>Order Status</h5>
                        <p>Current order progress</p>
                    </div>
                </div>

                @php
                    $steps = [
                        'pending' => 0,
                        'processing' => 1,
                        'shipped' => 2,
                        'delivered' => 3,
                        'completed' => 3,
                    ];

                    $step = $steps[$status] ?? -1;
                @endphp

                @if (in_array($status, ['cancelled', 'failed']))
                    <div class="status-message status-error">
                        <i class="bi bi-exclamation-circle"></i>

                        <div>
                            <strong>{{ $statusLabel }}</strong>
                            <p>
                                This order is {{ strtolower($statusLabel) }}.
                                Please contact support if you need assistance.
                            </p>
                        </div>
                    </div>

                @elseif ($step >= 0)

                    <div class="order-timeline">

                        @foreach ([
                            'pending' => 'Order Placed',
                            'processing' => 'Processing',
                            'shipped' => 'Shipped',
                            'delivered' => 'Delivered',
                        ] as $key => $label)

                            @php
                                $currentStep = $steps[$key];
                                $done = $step >= $currentStep;
                            @endphp

                            <div class="timeline-step {{ $done ? 'is-done' : '' }}">

                                <div class="timeline-icon">
                                    @if ($done)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-circle"></i>
                                    @endif
                                </div>

                                <div class="timeline-content">
                                    <strong>{{ $label }}</strong>

                                    @if ($key === 'pending')
                                        <small>
                                            {{ $order->created_at->format('d M Y') }}
                                        </small>
                                    @elseif ($key === $status)
                                        <small>Current status</small>
                                    @endif
                                </div>

                            </div>

                        @endforeach

                    </div>

                @else
                    <div class="status-message">
                        <i class="bi bi-info-circle"></i>
                        <div>
                            <strong>{{ $statusLabel }}</strong>
                            <p>
                                Your order status will be updated when
                                more information becomes available.
                            </p>
                        </div>
                    </div>
                @endif

            </div>

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">

            {{-- Summary --}}
            <div class="details-card summary-card mb-4">

                <div class="card-heading">
                    <h5>Order Summary</h5>
                </div>

                <div class="summary-line">
                    <span>Order Number</span>
                    <strong>#{{ $order->id }}</strong>
                </div>

                <div class="summary-line">
                    <span>Items</span>
                    <strong>{{ $order->items->sum('quantity') }}</strong>
                </div>

                <div class="summary-line">
                    <span>Payment Status</span>
                    <strong>{{ ucfirst($order->payment_status ?? 'N/A') }}</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                    <span>Total</span>
                    <strong>
                        {{ number_format($order->total_price, 2) }} EGP
                    </strong>
                </div>

                <p class="summary-note">
                    Final order total
                </p>

            </div>

            {{-- Order Info --}}
            <div class="details-card info-card mb-4">

                <div class="card-heading">
                    <h5>Order Information</h5>
                </div>

                <div class="info-item">
                    <i class="bi bi-calendar3"></i>

                    <div>
                        <small>Order Date</small>
                        <strong>
                            {{ $order->created_at->format('d M Y') }}
                        </strong>
                    </div>
                </div>

                <div class="info-item">
                    <i class="bi bi-receipt"></i>

                    <div>
                        <small>Order Reference</small>
                        <strong>#{{ $order->id }}</strong>
                    </div>
                </div>

            </div>

            <a href="{{ route('orders.index') }}" class="back-orders">
                <i class="bi bi-arrow-left"></i>
                Back to My Orders
            </a>

        </div>
    </div>
</div>

@endsection
