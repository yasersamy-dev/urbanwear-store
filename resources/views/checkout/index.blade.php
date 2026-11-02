@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/checkout.css')}}">
@endpush

@section('content')

@php
    $subtotal = 0;

    foreach ($cart as $item) {
        $subtotal += (float) $item['price'] * (int) $item['quantity'];
    }

    $shipping = 0;
    $total = $subtotal + $shipping;
@endphp

<div class="checkout-page">
    <div class="container checkout-wrapper">

        <div class="checkout-heading">
            <h1>Checkout</h1>
            <p>Complete your order in a few simple steps.</p>
        </div>

        {{-- Progress --}}
        <div class="checkout-stepper" aria-label="Checkout progress">
            <div class="checkout-step active" id="step-1">
                <span class="step-number">1</span>
                <span>Shipping</span>
            </div>

            <div class="checkout-step" id="step-2">
                <span class="step-number">2</span>
                <span>Payment</span>
            </div>

            <div class="checkout-step" id="step-3">
                <span class="step-number">3</span>
                <span>Review Order</span>
            </div>
        </div>

        @if(empty($cart))
            <div class="checkout-card checkout-empty">
                <h4>Your cart is empty</h4>
                <p>Add some products before proceeding to checkout.</p>
                <a href="{{ url('/') }}" class="btn btn-dark checkout-btn mt-2">
                    Continue Shopping
                </a>
            </div>
        @else

        <form
            id="checkout-form"
            action="{{ route('checkout.placeOrder') }}"
            method="POST"
        >
            @csrf

            <div class="row g-4">

                {{-- Left: Checkout form --}}
                <div class="col-lg-7">

                    <div class="checkout-card">

                        {{-- STEP 1 --}}
                        <section class="step-content" id="content-1">

                            <h2 class="checkout-card-title">Shipping Details</h2>
                            <p class="checkout-card-description">
                                Enter the information needed to deliver your order.
                            </p>

                            @if($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    Please review the information you entered.
                                    <ul class="mb-0 mt-2">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="checkout-field">
                                <label for="customer_name" class="form-label">
                                    Full Name *
                                </label>

                                <input
                                    type="text"
                                    id="customer_name"
                                    name="customer_name"
                                    class="form-control required"
                                    value="{{ old('customer_name', auth()->user()->name) }}"
                                    autocomplete="name"
                                    required
                                >

                                <div class="invalid-feedback">
                                    Please enter your full name.
                                </div>
                            </div>

                            <div class="checkout-field">
                                <label for="customer_email" class="form-label">
                                    Email Address *
                                </label>

                                <input
                                    type="email"
                                    id="customer_email"
                                    name="customer_email"
                                    class="form-control required"
                                    value="{{ old('customer_email', auth()->user()->email) }}"
                                    autocomplete="email"
                                    required
                                >

                                <div class="invalid-feedback">
                                    Please enter a valid email address.
                                </div>
                            </div>

                            <div class="checkout-field">
                                <label for="customer_phone" class="form-label">
                                    Phone Number *
                                </label>

                                <input
                                    type="tel"
                                    id="customer_phone"
                                    name="customer_phone"
                                    class="form-control required"
                                    value="{{ old('customer_phone') }}"
                                    autocomplete="tel"
                                    inputmode="tel"
                                    required
                                >

                                <div class="invalid-feedback">
                                    Please enter your phone number.
                                </div>
                            </div>

                            <div class="checkout-field">
                                <label for="customer_address" class="form-label">
                                    Street Address *
                                </label>

                                <textarea
                                    id="customer_address"
                                    name="customer_address"
                                    class="form-control required"
                                    autocomplete="street-address"
                                    required
                                >{{ old('customer_address') }}</textarea>

                                <div class="invalid-feedback">
                                    Please enter your delivery address.
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="checkout-field">
                                        <label for="customer_city" class="form-label">
                                            City *
                                        </label>

                                        <input
                                            type="text"
                                            id="customer_city"
                                            name="customer_city"
                                            class="form-control required"
                                            value="{{ old('customer_city') }}"
                                            autocomplete="address-level2"
                                            required
                                        >

                                        <div class="invalid-feedback">
                                            Please enter your city.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="checkout-field">
                                        <label for="customer_country" class="form-label">
                                            Country *
                                        </label>

                                        <input
                                            type="text"
                                            id="customer_country"
                                            name="customer_country"
                                            class="form-control required"
                                            value="{{ old('customer_country', 'Egypt') }}"
                                            autocomplete="country-name"
                                            required
                                        >

                                        <div class="invalid-feedback">
                                            Please enter your country.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="checkout-actions">
                                <a
                                    href="{{ url('/') }}"
                                    class="btn checkout-btn checkout-btn-secondary"
                                >
                                    Continue Shopping
                                </a>

                                <button
                                    type="button"
                                    class="btn checkout-btn checkout-btn-primary"
                                    onclick="nextStep(2)"
                                >
                                    Continue to Payment →
                                </button>
                            </div>
                        </section>

                        {{-- STEP 2 --}}
                        <section class="step-content d-none" id="content-2">

                            <h2 class="checkout-card-title">Payment Method</h2>
                            <p class="checkout-card-description">
                                Choose how you would like to pay for your order.
                            </p>

                            <label class="payment-option selected" for="payment-cash">
                                <input
                                    type="radio"
                                    id="payment-cash"
                                    name="payment_method"
                                    value="cash"
                                    {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }}
                                >

                                <span class="payment-icon">💵</span>

                                <span>
                                    <span class="payment-option-title d-block">
                                        Cash on Delivery
                                    </span>
                                    <span class="payment-option-description">
                                        Pay when your order arrives.
                                    </span>
                                </span>
                            </label>

                            <label class="payment-option" for="payment-stripe">
                                <input
                                    type="radio"
                                    id="payment-stripe"
                                    name="payment_method"
                                    value="stripe"
                                    {{ old('payment_method') === 'stripe' ? 'checked' : '' }}
                                >

                                <span class="payment-icon">💳</span>

                                <span>
                                    <span class="payment-option-title d-block">
                                        Credit or Debit Card
                                    </span>
                                    <span class="payment-option-description">
                                        Continue to the secure payment page.
                                    </span>
                                </span>
                            </label>

                            <div class="summary-security">
                                <span>🔒</span>
                                <span>
                                    Your payment details are handled by the selected
                                    payment provider. Never share your card details
                                    directly with the store.
                                </span>
                            </div>

                            <div class="checkout-actions">
                                <button
                                    type="button"
                                    class="btn checkout-btn checkout-btn-secondary"
                                    onclick="prevStep(1)"
                                >
                                    ← Back
                                </button>

                                <button
                                    type="button"
                                    class="btn checkout-btn checkout-btn-primary"
                                    onclick="nextStep(3)"
                                >
                                    Review Order →
                                </button>
                            </div>
                        </section>

                        {{-- STEP 3 --}}
                        <section class="step-content d-none" id="content-3">

                            <h2 class="checkout-card-title">Review Your Order</h2>
                            <p class="checkout-card-description">
                                Make sure your details are correct before placing your order.
                            </p>

                            <div class="review-section">
                                <div class="review-section-heading">
                                    <h5>Shipping Information</h5>

                                    <button
                                        type="button"
                                        class="review-edit"
                                        onclick="prevStep(1)"
                                    >
                                        Edit
                                    </button>
                                </div>

                                <div class="review-value" id="review-shipping"></div>
                            </div>

                            <div class="review-section">
                                <div class="review-section-heading">
                                    <h5>Payment Method</h5>

                                    <button
                                        type="button"
                                        class="review-edit"
                                        onclick="prevStep(2)"
                                    >
                                        Edit
                                    </button>
                                </div>

                                <div class="review-value" id="review-payment"></div>
                            </div>

                            <div class="review-section">
                                <div class="review-section-heading">
                                    <h5>Order Total</h5>
                                </div>

                                <div class="review-value">
                                    {{ number_format($total, 2) }} EGP
                                </div>
                            </div>

                            <div class="checkout-actions">
                                <button
                                    type="button"
                                    class="btn checkout-btn checkout-btn-secondary"
                                    onclick="prevStep(2)"
                                >
                                    ← Back
                                </button>

                                <button
                                    type="submit"
                                    id="submit-btn"
                                    class="btn checkout-btn checkout-btn-primary"
                                >
                                    <span id="submit-btn-text">Confirm Order</span>
                                </button>
                            </div>

                            <p class="text-muted text-center mt-3 mb-0"
                               style="font-size: 12px;">
                                By confirming, you agree to proceed with this order.
                            </p>
                        </section>

                    </div>
                </div>

                {{-- Right: Order summary --}}
                <div class="col-lg-5">

                    <aside class="checkout-card summary-card">

                        <h2 class="summary-title">Order Summary</h2>

                        <div class="summary-items">

                            @foreach($cart as $item)

                                <div class="summary-item">

                                    {{-- Add an image URL here if your cart items contain one. --}}
                                    <div class="summary-product-placeholder">
                                        👕
                                    </div>

                                    <div class="summary-product-details">
                                        <div class="summary-product-name">
                                            {{ $item['name'] }}
                                        </div>

                                        <div class="summary-product-quantity">
                                            Quantity: {{ $item['quantity'] }}
                                        </div>
                                    </div>

                                    <div class="summary-product-price">
                                        {{ number_format($item['price'] * $item['quantity'], 2) }}
                                        EGP
                                    </div>

                                </div>

                            @endforeach

                        </div>

                        <hr class="summary-divider">

                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>{{ number_format($subtotal, 2) }} EGP</span>
                        </div>

                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>
                                {{ number_format($shipping, 2) }} EGP
                            </span>
                        </div>

                        <hr class="summary-divider">

                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <span>{{ number_format($total, 2) }} EGP</span>
                        </div>

                        <div class="summary-security">
                            <span>🛡️</span>
                            <span>
                                Your order details are protected. Final prices
                                and product availability are verified by the server.
                            </span>
                        </div>

                    </aside>

                </div>
            </div>
        </form>
        @endif

    </div>
</div>

<script>
(function () {
    const form = document.getElementById('checkout-form');

    if (!form) return;

    let submitting = false;

    const stepContents = document.querySelectorAll('.step-content');
    const stepIndicators = document.querySelectorAll('.checkout-step');

    function showStep(step) {
        stepContents.forEach(function (content) {
            content.classList.add('d-none');
        });

        document.getElementById('content-' + step).classList.remove('d-none');

        stepIndicators.forEach(function (indicator, index) {
            const current = index + 1;

            indicator.classList.toggle('active', current === step);
            indicator.classList.toggle('completed', current < step);

            const number = indicator.querySelector('.step-number');

            if (number) {
                number.textContent = current < step ? '✓' : current;
            }
        });

        window.scrollTo({
            top: document.querySelector('.checkout-heading').offsetTop - 20,
            behavior: 'smooth'
        });
    }

    function validateSection(sectionId) {
        const section = document.getElementById(sectionId);
        const fields = section.querySelectorAll('.required');
        let firstInvalid = null;

        fields.forEach(function (field) {
            field.classList.remove('is-invalid');

            if (!field.checkValidity() || !field.value.trim()) {
                field.classList.add('is-invalid');

                if (!firstInvalid) {
                    firstInvalid = field;
                }
            }
        });

        if (firstInvalid) {
            firstInvalid.focus();
            return false;
        }

        return true;
    }

    function updatePaymentSelection() {
        document.querySelectorAll('.payment-option').forEach(function (option) {
            const radio = option.querySelector('input[type="radio"]');

            option.classList.toggle('selected', radio.checked);
        });
    }

    function updateReview() {
        const name = document.getElementById('customer_name').value.trim();
        const email = document.getElementById('customer_email').value.trim();
        const phone = document.getElementById('customer_phone').value.trim();
        const address = document.getElementById('customer_address').value.trim();
        const city = document.getElementById('customer_city').value.trim();
        const country = document.getElementById('customer_country').value.trim();

        // textContent prevents user-entered values from being interpreted as HTML.
        const shippingReview = document.getElementById('review-shipping');
        shippingReview.replaceChildren();

        [name, email, phone, address, city, country].forEach(function (value) {
            const line = document.createElement('div');
            line.textContent = value;
            shippingReview.appendChild(line);
        });

        const selectedPayment = form.querySelector(
            'input[name="payment_method"]:checked'
        );

        document.getElementById('review-payment').textContent =
            selectedPayment && selectedPayment.value === 'stripe'
                ? 'Credit or Debit Card'
                : 'Cash on Delivery';
    }

    window.nextStep = function (step) {
        if (step === 2 && !validateSection('content-1')) {
            return;
        }

        if (step === 3) {
            if (!validateSection('content-1')) {
                showStep(1);
                return;
            }

            if (!form.querySelector('input[name="payment_method"]:checked')) {
                showStep(2);
                return;
            }

            updateReview();
        }

        showStep(step);
    };

    window.prevStep = function (step) {
        showStep(step);
    };

    form.querySelectorAll('.required').forEach(function (field) {
        field.addEventListener('input', function () {
            if (field.checkValidity() && field.value.trim()) {
                field.classList.remove('is-invalid');
            }
        });
    });

    form.querySelectorAll('input[name="payment_method"]').forEach(function (radio) {
        radio.addEventListener('change', updatePaymentSelection);
    });

    form.addEventListener('submit', function (event) {
        if (submitting) {
            event.preventDefault();
            return;
        }

        if (!validateSection('content-1')) {
            event.preventDefault();
            showStep(1);
            return;
        }

        if (!form.querySelector('input[name="payment_method"]:checked')) {
            event.preventDefault();
            showStep(2);
            return;
        }

        submitting = true;

        const button = document.getElementById('submit-btn');
        const buttonText = document.getElementById('submit-btn-text');

        button.disabled = true;
        buttonText.textContent = 'Processing...';
    });

    updatePaymentSelection();
})();
</script>

@endsection