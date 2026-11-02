<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;


class UserOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->with('items.product')
            ->paginate(5);

        return view('orders.index', compact('orders'));
    }

    public function show($id){
        $order = Order::where('user_id', auth()->id())
        ->with('items.product')
        ->findOrFail($id);
        return view('orders.show', compact('order'));
    }
}
