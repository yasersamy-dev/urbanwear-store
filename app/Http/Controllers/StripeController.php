<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\OrderService;
use Stripe\Webhook;


class StripeController extends Controller
{
    public function handle(Request $request)
{
     $payload = $request->getContent();
    $sigHeader = $request->header('Stripe-Signature');

    try {

        $event = Webhook::constructEvent(
            $payload,
            $sigHeader,
            config('services.stripe.webhook_secret')
        );

    } catch (\Exception $e) {
        return response('Invalid webhook', 400);
    }

    if ($event->type === 'checkout.session.completed') {

        $session = $event->data->object;

        $order = Order::find($session->metadata->order_id);

        if ($order && $order->payment_status === 'unpaid') {

            app(OrderService::class)
                ->confirmPaidOrder($order);
        }
    }

    return response()->json(['status' => 'success']);
}
}
