<?php

namespace App\Services;
use Illuminate\Support\Facades\Cache;
use App\Models\Category;
use App\Models\Product;

class HomeService
{
    public function getHomeCategories(){
    return Cache::remember('home_categories', now()->addMinutes(30),
    function () {
      return Category::select('id','name','slug','image')->get(); 
    });
    }

    public function getFeaturedProducts()
    {
     return Product::with('category')
      ->latest()
      ->take(4)
      ->get();
    }
}
