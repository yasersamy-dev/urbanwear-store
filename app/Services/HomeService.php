<?php

namespace App\Services;
use Illuminate\Support\Facades\Cache;
use App\Models\Category;

class HomeService
{
    public function getHomeCategories(){
    return Cache::remember('home_categories', now()->addMinutes(30) ,
    function () {
      return Category::with(['products' => function($query){
        $query->where('is_active', true)
              ->take(4);
             }])->get();   
    });
    }
}
