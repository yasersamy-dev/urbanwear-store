@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">🛒 Your Cart</h2>

    @if(count($cart))
        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th style="width:150px;">Qty</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="cart-body">

                    @php $total = 0; @endphp

                    @foreach($cart as $id => $item)
                        @php 
                            $itemTotal = $item['price'] * $item['quantity'];
                            $total += $itemTotal;
                        @endphp

                        <tr id="row-{{ $id }}">

                           
                            <td class="d-flex align-items-center gap-3">
                                <img src="{{ $item['image'] ? asset($item['image']) : 'https://via.placeholder.com/80' }}" width="70" class="rounded">
                                <span>{{ $item['name'] }}</span>
                            </td>

                            <td>{{ $item['price'] }} EGP</td>

                          
                            <td>
                                <div class="d-flex">
                                    <button onclick="changeQty({{ $id }}, -1)" class="btn btn-light">-</button>
                                    <input id="qty-{{ $id }}" type="text" value="{{ $item['quantity'] }}" class="form-control text-center">
                                    <button onclick="changeQty({{ $id }}, 1)" class="btn btn-light">+</button>
                                </div>
                            </td>

                            <td id="item-total-{{ $id }}">{{ $itemTotal }} EGP</td>

                            
                            <td>
                                <button onclick="removeItem({{ $id }})" class="btn btn-danger btn-sm">
                                    ✕
                                </button>
                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

        
        <div class="text-end mt-4">
            <h4>Total: <span id="cart-total">{{ $total }}</span> EGP</h4>

            <a href="{{ route('checkout.index') }}" class="btn btn-dark w-25 mt-2">
                Buy Now
            </a>
        </div>

    @else
        <p>Your cart is empty</p>
    @endif
</div>


<script>
function changeQty(id, change) {
    let input = document.getElementById('qty-' + id);
    let qty = parseInt(input.value) + change;

    if (qty < 1) qty = 1;

    input.value = qty;

    fetch(`/cart/update/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ quantity: qty })
    }).then(() => location.reload());
}

function removeItem(id) {
    fetch(`/cart/remove/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    }).then(() => {
        document.getElementById('row-' + id).remove();
          location.reload();
    });
}
</script>

@endsection