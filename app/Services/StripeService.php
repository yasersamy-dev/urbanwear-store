<?php

namespace App\Services;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeService
{
    public function createCheckoutSession($order)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

         $amountInPiastres = (int) round(
        (float) $order->total_price * 100
       );


        return Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'egp',
                    'product_data' => [
                        'name' => 'Order #' . $order->order_number,
                    ],
                    'unit_amount' => $amountInPiastres,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('checkout.success')
            . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),
            'metadata' => [
            'order_id' => $order->id,
            ],
        ]);
    }

}
