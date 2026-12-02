<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Services\Admin\OrderService;
use App\Http\Requests\admin\UpdateOrderRequest;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService
    )
    {
    }


    public function index(Request $request)
{
    $orders = $this->orderService->index(
        $request->only(['search','status'])
    );
    return view('admin.orders.index', compact('orders'));
}

    public function show(Order $order)
    {
        $order = $this->orderService->show(
            $order
        );

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderRequest $request, Order $order)
    {
       
       $this->orderService->updateStatus(
        $order,
        $request->validated('status')
       );

        return redirect()->route('admin.orders.index')
      ->with('success', 'Status updated');
    }
}
