<?php

namespace App\Services\Admin;
use App\Models\Order;

class OrderService
{
   public function index(array $data){
    $query = Order::query()->with('user');

    if (!empty($data['search'])) {
        $search = trim($data['search']);

        $query->where(function ($q) use ($search) {
            if (ctype_digit($search)) {
                $q->orWhere('id', (int) $search);
            }

            $q->orWhereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('email', 'like', "%{$search}%");
            });
        });
    }

    if (!empty($data['status'])) {
        $query->where('status', $data['status']);
    }

       return $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

   }


public function show(Order $order)
{
  return  $order->load('user','items.product');
}

public function updateStatus(Order $order , string $status){
     $order->update([
            'status' =>$status
    ]);
}
}
