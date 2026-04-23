<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\EditProductRequest;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::with('category');

    if ($request->search) {
        $query->where('name','like','%'.$request->search.'%');
    }

    $products = $query->latest()->paginate(10);

    return view('admin.products.index', compact('products'));
}

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(CreateProductRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        if ($request->hasFile('image')) {
         $data['image'] = $request->file('image')->store('products', 'public');
     }
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created');
    }

    public function show(Product $product)
{
    return view('admin.products.show', compact('product'));
}

    public function edit(Product $product)
    {
       $categories = Category::all();
        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(EditProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
     if ($request->hasFile('image')) {
     if ($product->image && Storage::disk('public')->exists($product->image)) {
         Storage::disk('public')->delete($product->image);
     }

    $data['image'] = $request->file('image')->store('products', 'public');
}
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Updated');
    }

    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
        Storage::disk('public')->delete($product->image);
    }
        $product->delete();
        return back()->with('success', 'Deleted');
    }

    
}
