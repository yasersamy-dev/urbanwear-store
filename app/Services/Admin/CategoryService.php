<?php

namespace App\Services\Admin;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryService
{
    public function index(array $data)
    {
    $query = Category::query()
        ->withCount('products');

    if (!empty($data['search'])) {
        $search = $data['search'];

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('slug', 'like', "%{$search}%");
        });
    }

       return  $query
        ->latest()
        ->paginate(10)
        ->withQueryString();
    }


    public function storeCategory(array $data): Category
    {
        $data['slug'] = Str::slug($data['name']);

        Category::create($data);
    }

    public function updateCategory(Category $category,array $data): Category
 {
    $data['slug'] = Str::slug($data['name']);

    $category->update($data);

    return $category;
}



public function destroy(Category $category): bool
{
    if ($category->products()->exists()) {
        return false;
    }

    return (bool) $category->delete();
}
}
