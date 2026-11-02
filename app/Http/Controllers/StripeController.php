<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\OrderService;
use Stripe\Webhook;
use Stripe\Checkout\Session as StripeSession;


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

    if ($session->payment_status !== 'paid') {
        return response()->json(['status' => 'received']);
    }

    $orderId = $session->metadata->order_id ?? null;

    if (!$orderId) {
        return response()->json(['status' => 'missing_order_id'], 400);
    }

    $order = Order::find($orderId);

    if (!$order) {
        return response()->json(['status' => 'order_not_found'], 404);
    }

    if ($order->payment_status === 'unpaid') {
        app(OrderService::class)->confirmPaidOrder($order);
    }

    $order->refresh();

    if ($order->payment_status === 'paid') {
        event(new OrderPlaced($order));
    }
}
    return response()->json(['status' => 'success']);
}

public function success(Request $request)
{
    $sessionId = $request->query('session_id');

    if (!is_string($sessionId) || !str_starts_with($sessionId, 'cs_')) {
        return view('checkout.success', [
            'paymentState' => 'invalid',
            'order' => null,
        ]);
    }

    try {
        \Stripe\Stripe::setApiKey(
        config('services.stripe.secret')
    );
        $session = StripeSession::retrieve($sessionId);
    } catch (\Throwable $e) {
        report($e);

        return view('checkout.success', [
            'paymentState' => 'checking',
            'order' => null,
        ]);
    }

    $orderId = $session->metadata->order_id ?? null;

    if (!$orderId) {
        return view('checkout.success', [
            'paymentState' => 'invalid',
            'order' => null,
        ]);
    }

    $order = Order::find($orderId);

    // Ensure this Stripe session belongs to the requested order.
    if (!$order || $session->client_reference_id !== null &&
        (string) $session->client_reference_id !== (string) $order->id) {
        return view('checkout.success', [
            'paymentState' => 'invalid',
            'order' => null,
        ]);
    }

    if ($session->metadata->order_id != $order->id) {
        return view('checkout.success', [
            'paymentState' => 'invalid',
            'order' => null,
        ]);
    }

    if ($order->payment_status === 'paid') {
        $paymentState = 'success';
    } elseif ($session->payment_status === 'paid') {
        // Stripe confirms payment, but the webhook may not have updated
        // the database yet.
        $paymentState = 'checking';
    } elseif ($session->status === 'expired') {
        $paymentState = 'expired';
    } else {
        $paymentState = 'checking';
    }

    return view('checkout.success', compact(
        'paymentState',
        'order'
    ));
}
}
