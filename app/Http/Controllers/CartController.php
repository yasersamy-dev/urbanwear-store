<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function add(Request $request, $id)
{
    $request->validate([
    'quantity' => 'nullable|integer|min:1|max:100'
     ]);
    
    $product = Product::findOrFail($id);

    $cart = session()->get('cart', []);
    $quantity = $request->quantity ?? 1;

    if (isset($cart[$id])) {
        $cart[$id]['quantity'] += $quantity;
    } else {
        $cart[$id] = [
            "name" => $product->name,
            "price" => $product->price,
            "image" => $product->image,
            "quantity" => $quantity
        ];
    }

    session()->put('cart', $cart);

    
    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'message' => 'Product added',
            'cartCount' => array_sum(array_column($cart, 'quantity'))
        ]);
    }

    return back()->with('success', 'Product added to cart');
}
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, (int)$request->quantity);
            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true
        ]);
    }


    public function remove($id)
{
    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    return response()->json([
        'success' => true
    ]);
}
}
