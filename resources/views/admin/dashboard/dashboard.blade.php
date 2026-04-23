@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1 class="fw-bold mb-4">📊 Admin Dashboard</h1>
@stop

@section('content')


<div class="row g-4">

    <!-- Products -->
    <div class="col-lg-3 col-md-6">
        
            <div class="card shadow-sm border-0 hover-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">Products</h6>
                        <h2 class="fw-bold">{{ $productsCount }}</h2>
                    </div>
                    <div class="icon-box bg-primary">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
        
    </div>

    <!-- Orders -->
    <div class="col-lg-3 col-md-6">
        <div class="card shadow-sm border-0 hover-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Orders</h6>
                    <h2 class="fw-bold">{{ $ordersCount }}</h2>
                </div>
                <div class="icon-box bg-success">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Users -->
    <div class="col-lg-3 col-md-6">
       
        <div class="card shadow-sm border-0 hover-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Users</h6>
                    <h2 class="fw-bold">{{ $usersCount }}</h2>
                </div>
                <div class="icon-box bg-warning">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        
    </div>

    <!-- Categories -->
    <div class="col-lg-3 col-md-6">
        
        <div class="card shadow-sm border-0 hover-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Categories</h6>
                    <h2 class="fw-bold">{{ $categoriesCount }}</h2>
                </div>
                <div class="icon-box bg-danger">
                    <i class="fas fa-tags"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue -->
<div class="col-lg-3 col-md-6">
    <div class="card shadow-sm border-0 hover-card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h6 class="text-muted">Revenue</h6>
                <h2 class="fw-bold text-success">${{ $revenue }}</h2>
            </div>
            <div class="icon-box bg-success">
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>
    </div>
</div>

<!-- Pending Orders -->
<div class="col-lg-3 col-md-6">
    <div class="card shadow-sm border-0 hover-card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h6 class="text-muted">Pending Orders</h6>
                <h2 class="fw-bold">{{ $pendingOrders }}</h2>
            </div>
            <div class="icon-box bg-warning">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>
</div>
   
</div>


<!-- Charts -->
<div class="row mt-5">

    
    <div class="col-md-6">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="fw-bold">📈 Sales (Last 7 Days)</h5>
        </div>
        <div class="card-body">
            <canvas id="salesChart"
                data-labels='@json(array_keys($salesData->toArray()))'
                data-values='@json(array_values($salesData->toArray()))'>
            </canvas>
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="fw-bold">👥 Users Growth</h5>
        </div>
        <div class="card-body">
            <canvas id="usersChart"
                data-labels='@json(array_keys($usersGrowth->toArray()))'
                data-values='@json(array_values($usersGrowth->toArray()))'>
            </canvas>
        </div>
    </div>
</div>

</div>


<div class="row mt-5">

    <!-- Top Products -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="fw-bold">🔥 Top Products</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach($topProducts as $product)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $product->name }}
                            <span class="badge bg-primary">
                                {{ $product->orders_count }} orders
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="fw-bold">🕒 Recent Users</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach($recentUsers as $user)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $user->name }}
                            <small class="text-muted">
                                {{ $user->created_at->diffForHumans() }}
                            </small>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

</div>


<!-- Latest Orders -->
<div class="card mt-5 shadow-sm border-0">
    <div class="card-header bg-white">
        <h4 class="fw-bold">🧾 Latest Orders</h4>
    </div>

    <div class="card-body p-0">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latestOrders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                    <td class="text-success">${{ $order->total_price }}</td>
                    <td>
                        <span class="badge
                            @if($order->status == 'pending') bg-warning text-dark
                            @elseif($order->status == 'shipped') bg-info
                            @elseif($order->status == 'delivered') bg-success
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No orders</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@stop


@section('css')
<style>
.hover-card {
    transition: 0.3s;
    border-radius: 12px;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
.icon-box {
    width: 55px;
    height: 55px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 20px;
}
.card {
    border-radius: 15px;
}

.btn {
    border-radius: 10px;
}
</style>
@stop


@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/admin/dashboard.js') }}"></script>
@stop