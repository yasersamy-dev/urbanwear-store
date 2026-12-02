<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\CategoryService;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\StoreCategoryRequest;

class CategoryController extends Controller
{
    public function __construct(
        private CategoryService $categoryService
    )
    {
    }


public function index(Request $request)
{
    $categories = $this->categoryService->index(
        $request->only('search')
    );

    return view('admin.categories.index', compact('categories'));
}

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $this->categoryService->storeCategory(
            $request->validated()
        );

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $this->categoryService->updateCategory(
            $category,
            $data
        );

        return redirect()->route('admin.categories.index')
            ->with('success', 'Updated');
    }

    
public function destroy(Category $category)
{
    $deleted = $this->categoryService->destroy($category);

    if (! $deleted) {
        return back()->with('error', 'Category has products');
    }

    return back()->with('success', 'Deleted');
}

}