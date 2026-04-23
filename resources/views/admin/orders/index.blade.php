@extends('adminlte::page')

@section('title','Orders')

@section('content_header')
<h1 class="fw-bold">🧾 Orders</h1>
@stop

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header bg-white d-flex justify-content-between">

        
        <form class="d-flex">
            <input type="text" name="search" class="form-control me-2"
                   placeholder="Search by ID or Email">

            <select name="status" class="form-control me-2">
                <option value="">All</option>
                <option>pending</option>
                <option>processing</option>
                <option>shipped</option>
                <option>delivered</option>
                <option>cancelled</option>
            </select>

            <button class="btn btn-dark">Filter</button>
        </form>

    </div>

    <div class="card-body p-0">

        <table class="table table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>

                    <td>{{ $order->user->email ?? 'N/A' }}</td>

                    <td class="text-success fw-bold">
                        ${{ $order->total_price }}
                    </td>

                    <td>
                       <span class="badge d-flex align-items-center justify-content-center gap-1
                       @if($order->status=='pending') bg-warning text-dark
                       @elseif($order->status=='processing') bg-info
                       @elseif($order->status=='shipped') bg-primary
                       @elseif($order->status=='delivered') bg-success
                       @else bg-danger
                       @endif">
                   
                         
                           @if($order->status=='pending')
                               ⏳
                           @elseif($order->status=='processing')
                               ⚙️
                           @elseif($order->status=='shipped')
                               🚚
                           @elseif($order->status=='delivered')
                               ✅
                           @else
                               ❌
                           @endif
                   
                           
                           {{ ucfirst($order->status) }}
                   
                       </span>
                   </td>

                    <td>
                        <a href="{{ route('admin.orders.show',$order) }}"
                           class="btn btn-sm btn-info">👁</a>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

    <div class="card-footer">
        {{ $orders->links('pagination::bootstrap-4') }}
    </div>

</div>

@stop