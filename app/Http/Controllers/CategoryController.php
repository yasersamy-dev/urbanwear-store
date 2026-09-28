<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    public function __construct(private CategoryService $categoryService)
    {
    }

    public function show(Category $category, Request $request)
{
    $cacheKey = "category_{$category->id}_{$category->updated_at}_" .
     md5(json_encode($request->only(['min_price', 'max_price', 'sort', 'page'])));

    $products = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($category, $request) {

        $query = $this->categoryService->getCategoryProductsQuery($category);

        
        if ($request->sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

       
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        return $query->paginate(8)->withQueryString();
    });

    return view('categories.show', compact('category', 'products'));
}
}
