<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; 
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.*', function ($view) {
     $categories = Cache::rememberForever('nav_categories', function () {
        return Category::select('id', 'name', 'slug')->get();
     });

    $view->with('categories', $categories);
  });
    }
}
