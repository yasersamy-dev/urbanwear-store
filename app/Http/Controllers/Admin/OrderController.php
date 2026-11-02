<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
{
    $query = Order::query()->with('user');

    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            if (ctype_digit($search)) {
                $q->orWhere('id', (int) $search);
            }

            $q->orWhereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('email', 'like', "%{$search}%");
            });
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $orders = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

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
