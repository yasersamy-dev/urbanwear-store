<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\OrderFormRequest;
use App\Services\OrderService;
use App\Services\StripeService;
use App\Events\OrderPlaced;
// use App\jobs\OrderPlaced as JobsOrderPlaced;



class CheckoutController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private StripeService $stripeService
        )
    {
        
    }

    public function index()
    {
        $cart = session('cart', []);

        if(empty($cart)){
            return redirect()->route('cart.index')
                ->with('error', 'السلة فارغة');
        }

        return view('checkout.index', compact('cart'));
    }

    public function buyNow(Request $request, Product $product)
{
    $quantity = $request->quantity ?? 1;

    
    $cart = [
        $product->id => [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $quantity,
            'image' => $product->image,
        ]
    ];

    session()->put('cart', $cart);

    return redirect()->route('checkout.index');
}

    public function placeOrder(OrderFormRequest $request)
{
    $cart = session('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart.index')
            ->with('error', 'السلة فارغة');
    }

    $order = $this->orderService->placeOrder(
        $cart,
        $request->validated(),
        auth()->id()
    );
    session()->forget('cart');
    
      event(new OrderPlaced($order));

    // JobsOrderPlaced::dispatch($order)->delay(5);

    if ($request->payment_method === 'cash') {
        return redirect()->route('checkout.success')
            ->with('success', 'تم إنشاء الطلب والدفع عند الاستلام');

    } elseif ($request->payment_method === 'stripe') {

        $session = $this->stripeService->createCheckoutSession($order);

        $order->update([
            'stripe_session_id' => $session->id
        ]);

        return redirect($session->url);
    }
}
}
