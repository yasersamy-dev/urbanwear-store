@extends('adminlte::page')

@section('title', 'Dashboard')


@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@stop

@section('content_header')

    <div class="dashboard-heading">
        <div>
            <span class="dashboard-eyebrow">URBANWEAR / ADMINISTRATION</span>
            <h1>Dashboard Overview</h1>
            <p>Monitor your store performance and latest activity.</p>
        </div>

        <div class="dashboard-date">
            <i class="far fa-calendar-alt"></i>
            {{ now()->format('d M Y') }}
        </div>
    </div>
@stop

@section('content')

{{-- Statistics --}}
<div class="row g-3 dashboard-stats">

    @php
        $stats = [
            [
                'title' => 'Total Products',
                'value' => number_format($productsCount),
                'icon' => 'fas fa-box',
                'color' => 'blue',
                'note' => 'Products in your store',
            ],
            [
                'title' => 'Total Orders',
                'value' => number_format($ordersCount),
                'icon' => 'fas fa-shopping-bag',
                'color' => 'green',
                'note' => 'All registered orders',
            ],
            [
                'title' => 'Total Users',
                'value' => number_format($usersCount),
                'icon' => 'fas fa-users',
                'color' => 'purple',
                'note' => 'Registered accounts',
            ],
            [
                'title' => 'Categories',
                'value' => number_format($categoriesCount),
                'icon' => 'fas fa-layer-group',
                'color' => 'orange',
                'note' => 'Product categories',
            ],
            [
                'title' => 'Revenue',
                'value' => number_format($revenue, 2) . ' EGP',
                'icon' => 'fas fa-wallet',
                'color' => 'green',
                'note' => 'Total recorded revenue',
            ],
            [
                'title' => 'Pending Orders',
                'value' => number_format($pendingOrders),
                'icon' => 'fas fa-clock',
                'color' => 'orange',
                'note' => 'Orders awaiting processing',
            ],
        ];
    @endphp

    @foreach($stats as $stat)
        <div class="col-xl-4 col-md-6">
            <div class="stat-card">
                <div class="stat-content">
                    <span class="stat-title">{{ $stat['title'] }}</span>
                    <h3>{{ $stat['value'] }}</h3>
                    <span class="stat-note">{{ $stat['note'] }}</span>
                </div>

                <div class="stat-icon {{ $stat['color'] }}">
                    <i class="{{ $stat['icon'] }}"></i>
                </div>
            </div>
        </div>
    @endforeach

</div>


{{-- Analytics --}}
<div class="section-heading">
    <div>
        <h4>Analytics Overview</h4>
        <p>Track your store activity and performance.</p>
    </div>
</div>

<div class="row g-3 dashboard-charts">

    <div class="col-lg-6">
        <div class="dashboard-card chart-card">
            <div class="card-heading">
                <div>
                    <h5>Sales Performance</h5>
                    <p>Sales during the last 7 days</p>
                </div>
                <span class="heading-icon blue">
                    <i class="fas fa-chart-line"></i>
                </span>
            </div>

            <div class="chart-container">
                <canvas id="salesChart"
                    data-labels='@json(array_keys($salesData->toArray()))'
                    data-values='@json(array_values($salesData->toArray()))'>
                </canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="dashboard-card chart-card">
            <div class="card-heading">
                <div>
                    <h5>Users Growth</h5>
                    <p>New registered users over time</p>
                </div>
                <span class="heading-icon purple">
                    <i class="fas fa-chart-bar"></i>
                </span>
            </div>

            <div class="chart-container">
                <canvas id="usersChart"
                    data-labels='@json(array_keys($usersGrowth->toArray()))'
                    data-values='@json(array_values($usersGrowth->toArray()))'>
                </canvas>
            </div>
        </div>
    </div>

</div>


{{-- Store Insights --}}
<div class="section-heading">
    <div>
        <h4>Store Insights</h4>
        <p>Discover your best-selling products and recent customers.</p>
    </div>
</div>

<div class="row g-3">

    {{-- Top Products --}}
    <div class="col-lg-6">
        <div class="dashboard-card insight-card">

            <div class="card-heading">
                <div>
                    <h5>Top Products</h5>
                    <p>Your most popular products</p>
                </div>
                <span class="heading-icon orange">
                    <i class="fas fa-fire"></i>
                </span>
            </div>

            <div class="insight-list">
                @forelse($topProducts as $index => $product)
                    <div class="insight-item">
                        <div class="rank-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="insight-info">
                            <strong>{{ $product->name }}</strong>
                            <small>Popular product</small>
                        </div>

                        <span class="count-badge">
                            {{ $product->orders_count }} orders
                        </span>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-box-open"></i>
                        <p>No product data available yet.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>


    {{-- Recent Users --}}
    <div class="col-lg-6">
        <div class="dashboard-card insight-card">

            <div class="card-heading">
                <div>
                    <h5>Recent Users</h5>
                    <p>Recently joined customers</p>
                </div>
                <span class="heading-icon purple">
                    <i class="fas fa-user-plus"></i>
                </span>
            </div>

            <div class="insight-list">
                @forelse($recentUsers as $user)
                    <div class="insight-item">

                        <div class="user-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <div class="insight-info">
                            <strong>{{ $user->name }}</strong>
                            <small>Registered customer</small>
                        </div>

                        <span class="user-date">
                            {{ $user->created_at->diffForHumans() }}
                        </span>

                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <p>No users registered yet.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>

</div>


{{-- Latest Orders --}}
<div class="section-heading">
    <div>
        <h4>Recent Orders</h4>
        <p>Keep track of your latest store transactions.</p>
    </div>

    <span class="orders-count">
        {{ $latestOrders->count() }} Recent Orders
    </span>
</div>

<div class="dashboard-card orders-card">

    <div class="table-responsive">
        <table class="table orders-table mb-0">

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Order Date</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latestOrders as $order)

                    @php
                        $status = strtolower($order->status ?? 'pending');

                        $statusClasses = [
                            'pending' => 'warning',
                            'processing' => 'info',
                            'shipped' => 'primary',
                            'delivered' => 'success',
                            'completed' => 'success',
                            'cancelled' => 'danger',
                            'failed' => 'danger',
                        ];

                        $statusClass = $statusClasses[$status] ?? 'secondary';
                    @endphp

                    <tr>
                        <td>
                            <strong class="order-id">#{{ $order->id }}</strong>
                        </td>

                        <td>
                            <div class="customer-name">
                                <span class="customer-avatar">
                                    {{ strtoupper(substr($order->user->name ?? 'N', 0, 1)) }}
                                </span>
                                {{ $order->user->name ?? 'N/A' }}
                            </div>
                        </td>

                        <td>
                            <span class="order-date">
                                {{ $order->created_at->format('d M Y') }}
                            </span>
                        </td>

                        <td>
                            <strong class="order-amount">
                                {{ number_format($order->total_price, 2) }} EGP
                            </strong>
                        </td>

                        <td>
                            <span class="order-status {{ $statusClass }}">
                                <span class="status-dot"></span>
                                {{ ucfirst($status) }}
                            </span>
                        </td>

                        <td>
                            @if(Route::has('admin.orders.show'))
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="view-order-btn">
                                    <i class="far fa-eye"></i>
                                    View
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-shopping-bag"></i>
                                <p>No orders available yet.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>

@stop
