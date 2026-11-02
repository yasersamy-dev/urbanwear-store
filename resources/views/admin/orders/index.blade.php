@extends('adminlte::page')

@section('title', 'Orders')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/orders.css') }}">
@stop

@section('content_header')
<div class="orders-header">
    <div>
        <span class="orders-eyebrow">URBANWEAR / MANAGEMENT</span>
        <h1>Orders</h1>
        <p>Track and manage all customer orders.</p>
    </div>

    <div class="orders-total">
        <span>Total Orders</span>
        <strong>{{ $orders->total() }}</strong>
    </div>
</div>
@stop

@section('content')

@php
    $statusStyles = [
        'pending' => ['class' => 'status-pending', 'icon' => '⏳'],
        'processing' => ['class' => 'status-processing', 'icon' => '⚙'],
        'shipped' => ['class' => 'status-shipped', 'icon' => '🚚'],
        'delivered' => ['class' => 'status-delivered', 'icon' => '✓'],
        'cancelled' => ['class' => 'status-cancelled', 'icon' => '×'],
    ];
@endphp

<div class="orders-page">

    {{-- Filters --}}
    <div class="orders-panel">
        <div class="orders-panel-header">
            <div>
                <h5>All Orders</h5>
                <p>Search and filter your orders</p>
            </div>

            <span class="orders-count">
                {{ $orders->total() }} Orders
            </span>
        </div>

        <form method="GET" action="{{ route('admin.orders.index') }}"
              class="orders-filters">

            <div class="filter-search">
                <label for="search">Search</label>
                <div class="search-wrapper">
                    <span class="search-icon">⌕</span>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Order ID or customer email..."
                    >
                </div>
            </div>

            <div class="filter-status">
                <label for="status">Order Status</label>
                <select name="status" id="status">
                    <option value="">All statuses</option>
                    @foreach([
                        'pending',
                        'processing',
                        'shipped',
                        'delivered',
                        'cancelled'
                    ] as $status)
                        <option value="{{ $status }}"
                            @selected(request('status') === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-filter">
                    Apply Filters
                </button>

                <a href="{{ route('admin.orders.index') }}"
                   class="btn-reset">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Orders Table --}}
    <div class="orders-panel table-panel">

        <div class="table-responsive">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>ORDER</th>
                        <th>CUSTOMER</th>
                        <th>AMOUNT</th>
                        <th>STATUS</th>
                        <th class="text-right">ACTION</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        @php
                            $status = $statusStyles[$order->status]
                                ?? ['class' => 'status-default', 'icon' => '•'];
                        @endphp

                        <tr>
                            <td>
                                <div class="order-id">
                                    #{{ $order->id }}
                                </div>
                                <div class="order-meta">
                                    Order
                                </div>
                            </td>

                            <td>
                                <div class="customer-info">
                                    <div class="customer-avatar">
                                        {{ strtoupper(substr(
                                            $order->user->email ?? 'N',
                                            0,
                                            1
                                        )) }}
                                    </div>

                                    <div class="customer-details">
                                        <strong>
                                            {{ $order->user->email ?? 'N/A' }}
                                        </strong>
                                        <span>Customer</span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="order-amount">
                                    ${{ number_format((float) $order->total_price, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="order-status {{ $status['class'] }}">
                                    <span class="status-icon">
                                        {{ $status['icon'] }}
                                    </span>
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td class="text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="btn-view">
                                    View Details
                                    <span>→</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="orders-empty">
                                    <div class="empty-icon">⌕</div>
                                    <h4>No orders found</h4>
                                    <p>
                                        Try changing your search or filter.
                                    </p>
                                    <a href="{{ route('admin.orders.index') }}">
                                        Clear filters
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="orders-pagination">
                <span>
                    Showing {{ $orders->firstItem() ?? 0 }}
                    - {{ $orders->lastItem() ?? 0 }}
                    of {{ $orders->total() }} orders
                </span>

                {{ $orders->links('pagination::bootstrap-4') }}
            </div>
        @endif

    </div>

</div>
@stop



