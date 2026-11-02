<?php

namespace App\Services\Admin;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;

class DashboardService
{
    public function index(): array
{
   
        $productsCount = Product::count();

        $ordersCount = Order::count();

        $usersCount = User::count();

        $categoriesCount = Category::count();

        $latestOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        $salesData = Order::selectRaw(
            'DATE(created_at) as date, SUM(total_price) as total'
        )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->pluck('total', 'date');

        $usersGrowth = User::selectRaw(
            'DATE(created_at) as date, COUNT(*) as total'
        )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->pluck('total', 'date');

        $topProducts = Product::withCount('orders')
            ->orderByDesc('orders_count')
            ->take(5)
            ->get();

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        $revenue = Order::sum('total_price');

        $pendingOrders = Order::where('status', 'pending')
            ->count();
            
return [ 
    
    'productsCount' => $productsCount,
    'ordersCount' => $ordersCount,
    'usersCount' => $usersCount,
    'categoriesCount' => $categoriesCount,
    'latestOrders' => $latestOrders,
    'salesData' => $salesData,
    'usersGrowth' => $usersGrowth,
    'topProducts' => $topProducts,
    'recentUsers' => $recentUsers,
    'revenue' => $revenue,
    'pendingOrders' => $pendingOrders,

        ];
    }  
}
