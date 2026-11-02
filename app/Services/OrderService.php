<?php

namespace App\Services;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderService
{
      public function placeOrder(array $cart, array $data, ?int $userId = null)
    {
        return DB::transaction(function () use ($cart, $data, $userId) {

            $productIds = array_keys($cart);

            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;

            foreach ($cart as $productId => $item) {

                if (!isset($products[$productId])) {
                    throw new \Exception('منتج غير موجود');
                }

                $product = $products[$productId];

                if ($product->stock < $item['quantity']) {
                    throw new \Exception("الكمية المطلوبة من {$product->name} غير متاحة");
                }

                $subtotal += $product->price * $item['quantity'];
            }

            $shipping = 0;
            $discount = 0;
            $total = $subtotal + $shipping - $discount;

            $order = Order::create([
                'user_id' => $userId,
                'order_number' => 'ORD-' . now()->timestamp . rand(100,999),

                ...$data,

                'subtotal'        => $subtotal,
                'shipping_price'  => $shipping,
                'discount_amount' => $discount,
                'total_price'     => $total,

                'payment_status'  => 'unpaid',
                'status'          => 'pending',
            ]);

            foreach ($cart as $productId => $item) {

                $product = $products[$productId];

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'price'        => $product->price,
                    'quantity'     => $item['quantity'],
                    'total'        => $product->price * $item['quantity'],
                ]);
                $product->decrement('stock', $item['quantity']);
               
            }

            return $order;
        });
    }

    public function confirmPaidOrder(Order $order)
{
    $order->update([
        'payment_status' => 'paid',
        'status' => 'processing',
    ]);
}

}
    


