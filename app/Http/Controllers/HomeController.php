<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Services\HomeService;

class HomeController extends Controller
{
     public function __construct(private HomeService $homeService)
    {
        
    }
    public function index(){
        
     $categories = $this->homeService->getHomeCategories();
    $featuredProducts = $this->homeService-> getFeaturedProducts();
   


        return view('Home.Home', compact('categories','featuredProducts'));
    }

     public function search(Request $request)
    {
        $request->validate([
            'search' => 'required|string|max:255'
        ]);
        $search = $request->search;

        $products = Product::with('category')
            ->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%")
                      ->orWhereHas('category', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            })
            ->paginate(12);

        return view('Home.search', compact('products'));
    }
}

