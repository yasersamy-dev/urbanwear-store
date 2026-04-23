@extends('adminlte::page')

@section('title','Order Details')

@section('content')

<div class="card p-4 shadow-sm">

<h3>Order #{{ $order->id }}</h3>

<p><strong>User:</strong> {{ $order->user->email }}</p>
<p><strong>Total:</strong> ${{ $order->total_price }}</p>


<form method="POST" action="{{ route('admin.orders.updateStatus',$order) }}" >
@csrf
{{-- @method('PUT') --}}

<select name="status" class="form-control mb-3">
    <option value="pending">Pending</option>
    <option value="processing">Processing</option>
    <option value="shipped">Shipped</option>
    <option value="delivered">Delivered</option>
    <option value="cancelled">Cancelled</option>
</select>

<button class="btn btn-primary">Update Status</button>
</form>

<hr>

<h5>Items</h5>

<table class="table">
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
    </tr>

    @foreach($order->items as $item)
    <tr>
        <td>{{ $item->product->name ?? 'Product Deleted' }}</td>
        <td>{{ $item->quantity }}</td>
        <td>${{ $item->price }}</td>
    </tr>
    @endforeach

</table>

</div>

@stop