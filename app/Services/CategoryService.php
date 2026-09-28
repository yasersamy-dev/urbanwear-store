<?php

namespace App\Services;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class CategoryService
{
   public function getCategoryProductsQuery(Category $category)
    {
        return $category->products()
            ->where('is_active', true)
            ->with('category');
    }

}
