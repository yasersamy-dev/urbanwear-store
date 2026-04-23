<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
     public function index(Request $request)
    {
        $query = Order::with('user');

       
        if ($request->search) {
            $query->where(function($q) use ($request){
                $q->where('id', $request->search)
                  ->orWhereHas('user', function($q2) use ($request){
                      $q2->where('email','like','%'.$request->search.'%');
                  });
            });
        }

        
        if ($request->status) {
         $query->where('status', $request->status);
        }
        

        $orders = $query->latest()->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('user','items.product');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return redirect()->route('admin.orders.index')
      ->with('success', 'Status updated');
    }
}
