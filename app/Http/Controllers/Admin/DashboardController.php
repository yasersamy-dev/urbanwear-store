<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index()
{
    $productsCount = Product::count();
    $ordersCount = Order::count();
    $usersCount = User::count();
    $categoriesCount = Category::count();

    $latestOrders = Order::with('user')->latest()->take(5)->get();

    
    $salesData = Order::selectRaw('DATE(created_at) as date, SUM(total_price) as total')
        ->where('created_at', '>=', Carbon::now()->subDays(7))
        ->groupBy('date')
        ->pluck('total', 'date');

    $usersGrowth = User::selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->where('created_at', '>=', Carbon::now()->subDays(7))
        ->groupBy('date')
        ->pluck('total', 'date');

    
    $topProducts = Product::withCount('orders')
        ->orderByDesc('orders_count')
        ->take(5)
        ->get();

    
    $recentUsers = User::latest()->take(5)->get();

    $revenue = Order::sum('total_price');

    $pendingOrders = Order::where('status','pending')->count();

    return view('admin.dashboard.dashboard', compact(
        'productsCount',
        'ordersCount',
        'usersCount',
        'categoriesCount',
        'latestOrders',
        'salesData',
        'usersGrowth',
        'topProducts',
        'recentUsers',
        'revenue',
        'pendingOrders'
    ));
}
}
