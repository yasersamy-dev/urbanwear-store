@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="mb-4">Checkout</h2>

    <div class="stepper mb-4">
        <div class="step active" id="step-1">1. Address</div>
        <div class="step" id="step-2">2. Payment</div>
        <div class="step" id="step-3">3. Confirm</div>
    </div>

    <div class="row">

        
        <div class="col-md-6">

            <div class="card p-4">

                <form id="checkout-form" action="{{ route('checkout.placeOrder') }}" method="POST">
                    @csrf

                    
                    <div class="step-content" id="content-1">

                        <h4>Billing Details</h4>

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="customer_name" class="form-control required"
                                   value="{{ auth()->user()->name }}">
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="customer_email" class="form-control required"
                                   value="{{ auth()->user()->email }}">
                        </div>

                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="customer_phone" class="form-control required">
                        </div>

                        <div class="mb-3">
                            <label>Address</label>
                            <textarea name="customer_address" class="form-control required"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>City</label>
                            <input type="text" name="customer_city" class="form-control required">
                        </div>

                        <div class="mb-3">
                            <label>Country</label>
                            <input type="text" name="customer_country" class="form-control"
                                   value="Egypt">
                        </div>

                        <button type="button" class="btn btn-dark w-100" onclick="nextStep(2)">
                            Continue
                        </button>

                    </div>

                   {{-- 2 --}}
                    <div class="step-content d-none" id="content-2">

                        <h4>Payment Method</h4>

                        <div class="form-check mb-2">
                            <input type="radio" name="payment_method" value="cash" checked>
                            <label>Cash on Delivery</label>
                        </div>

                        <div class="form-check mb-3">
                            <input type="radio" name="payment_method" value="stripe">
                            <label>Credit Card (Stripe)</label>
                        </div>

                        <button type="button" class="btn btn-secondary w-100 mb-2" onclick="prevStep(1)">
                            Back
                        </button>

                        <button type="button" class="btn btn-dark w-100" onclick="nextStep(3)">
                            Continue
                        </button>

                    </div>

                    {{--  3 --}}
                    <div class="step-content d-none" id="content-3">

                        <h4>Confirm Order</h4>

                        <p>Click confirm to place your order.</p>

                        <button type="button" class="btn btn-secondary w-100 mb-2" onclick="prevStep(2)">
                            Back
                        </button>

                        <button id="submit-btn" class="btn btn-success w-100">
                            Confirm Order
                        </button>

                    </div>

                </form>

            </div>

        </div>

        
        <div class="col-md-6">

            <div class="card p-4">

                <h4>Order Summary</h4>

                <table class="table">

                    @php
                        $subtotal = 0;
                        $shipping = 0;
                    @endphp

                    @foreach($cart as $item)

                        @php
                            $itemTotal = $item['price'] * $item['quantity'];
                            $subtotal += $itemTotal;
                        @endphp

                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>x{{ $item['quantity'] }}</td>
                            <td>{{ $itemTotal }} EGP</td>
                        </tr>

                    @endforeach

                    <tr>
                        <td colspan="2">Subtotal</td>
                        <td>{{ $subtotal }} EGP</td>
                    </tr>

                    <tr>
                        <td colspan="2">Shipping</td>
                        <td>{{ $shipping }} EGP</td>
                    </tr>

                    <tr>
                        <td colspan="2"><strong>Total</strong></td>
                        <td><strong>{{ $subtotal + $shipping }} EGP</strong></td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>


<style>
.stepper {
    display: flex;
    justify-content: space-between;
}

.step {
    flex: 1;
    text-align: center;
    padding: 10px;
    border-bottom: 2px solid #ddd;
}

.step.active {
    border-color: #000;
    font-weight: bold;
}
</style>


<script>
function nextStep(step) {

   
    if (step === 2) {
        let valid = true;
        document.querySelectorAll('#content-1 .required').forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('is-invalid');
                valid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });

        if (!valid) return;
    }

    document.querySelectorAll('.step-content').forEach(el => el.classList.add('d-none'));
    document.getElementById('content-' + step).classList.remove('d-none');

    document.querySelectorAll('.step').forEach(el => el.classList.remove('active'));
    document.getElementById('step-' + step).classList.add('active');
}

function prevStep(step) {
    nextStep(step);
}


document.getElementById('checkout-form').addEventListener('submit', function () {
    let btn = document.getElementById('submit-btn');
    btn.innerHTML = 'Processing...';
    btn.disabled = true;
});
</script>

@endsection