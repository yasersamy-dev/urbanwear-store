<?php

namespace App\Services;
use App\Models\Product;

class CartService
{
    
    public function __construct()
    {
        
    }


    public function add(int $id, int $quantity = 1): int
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return array_sum(
            array_column($cart, 'quantity')
        );
    }


    public function update(int $id , int $quantity ): void
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, $quantity);
            session()->put('cart', $cart);
        }
    }
}
