<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\CartRequest;
use App\Services\CartService;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    )
    {

    }


    public function add(CartRequest $request, $id)
    {
        $cartCount = $this->cartService->add(
            (int) $id,
            (int) ($request->validated()['quantity'] ?? 1)
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Product added',
                'cartCount' => $cartCount,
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
    $validated = $request->validate([
        'quantity' => ['required', 'integer', 'min:1'],
    ]);

    $this->cartService->update(
        (int) $id,
        $validated['quantity']
    );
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
