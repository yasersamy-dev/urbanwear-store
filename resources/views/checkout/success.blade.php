
@extends('layouts.app')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/success.css')}}">
@endpush

@php
    $states = [
        'success' => [
            'icon' => '✓',
            'class' => 'success',
            'title' => 'Payment Successful!',
            'description' => 'Your payment has been confirmed. Your order is being processed.',
        ],
        'cash' => [
            'icon' => '✓',
            'class' => 'success',
            'title' => 'Order Placed Successfully!',
            'description' => 'Your order has been placed successfully. Payment will be made in cash upon delivery.',
        ],
        'checking' => [
            'icon' => '…',
            'class' => 'pending',
            'title' => 'Confirming Your Payment',
            'description' => 'We are checking your payment status. Please refresh this page shortly.',
        ],
        'expired' => [
            'icon' => '!',
            'class' => 'error',
            'title' => 'Payment Session Expired',
            'description' => 'Your payment session has expired. Please return to your order and try again.',
        ],
        'invalid' => [
            'icon' => '!',
            'class' => 'error',
            'title' => 'Unable to Verify Payment',
            'description' => 'We could not verify this payment session. Please check your orders or contact support.',
        ],
    ];

    $state = $states[$paymentState] ?? $states['checking'];
@endphp

<main class="payment-result">
    <section class="payment-card">

        <div class="payment-icon {{ $state['class'] }}"
             aria-hidden="true">
            {{ $state['icon'] }}
        </div>

        <h1>{{ $state['title'] }}</h1>

        <p class="payment-description">
            {{ $state['description'] }}
        </p>

        @if ($order)
            <div class="order-details">
                <div class="order-row">
                    <span>Order Number</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <div class="order-row">
                    <span>Total</span>
                    <strong>
                        {{ number_format((float) $order->total_price, 2) }}
                        EGP
                    </strong>
                </div>

                
             <div class="order-row">
                 <span>Payment Status</span>
                 <strong>
                     @if ($paymentState === 'success')
                         Paid
                     @elseif ($paymentState === 'cash')
                         Cash on Delivery
                     @elseif ($paymentState === 'expired')
                         Session Expired
                     @else
                         Pending Confirmation
                     @endif
                 </strong>
             </div>

            </div>
        @endif

        <a href="{{ url('/') }}" class="payment-button">
            Continue Shopping
        </a>

        <a href="{{ url('/contact') }}" class="payment-link">
            Need Help?
        </a>

    </section>
</main>

@endsection
