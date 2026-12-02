<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\EditProductRequest;
use App\Services\Admin\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService
    )
    {
    }
    public function index(Request $request)
{
    $products = $this->productService->index(
        $request->only('search')
    );

    return view('admin.products.index', compact('products'));
}

    public function create()
    {
        $categories = $this->productService->create();
        return view('admin.products.create', compact('categories'));
    }

    public function store(CreateProductRequest $request)
    {
        $product = $this->productService->store(
            $request->validated()
        );

        return redirect()->route('admin.products.index')->with('success', 'Product created');
    }

    public function show(Product $product)
{
    return view('admin.products.show', compact('product'));
}

    public function edit(Product $product)
    {
       $categories = $this->productService->edit(
        $product
       );
        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(EditProductRequest $request, Product $product)
    {
        $data = $request->validated();

        $this->productService->update(
            $data,
            $product
        );

        return redirect()->route('admin.products.index')->with('success', 'Updated');
    }
    
    
    public function destroy(Product $product)
    {
        $this->productService->destroy($product);

        return back()->with('success', 'Deleted');
    }
}
