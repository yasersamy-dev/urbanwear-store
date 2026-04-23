<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;


class ProductController extends Controller
{
    public function show(Category $category,Product $product){
    
    $relatedProducts = $category->products()
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        
        $product->load(['category']);

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
