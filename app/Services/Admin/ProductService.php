<?php

namespace App\Services\Admin;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ProductService
{
   public function index(array $data){

    $query = Product::with('category');

    if (!empty($data['search'])) {
        $query->where('name','like','%'.$data['search'].'%');
    }

     return $query->latest()->paginate(10);
   }

   public function create(){
       return $categories = Category::all();
   }

   public  function store(array $data): Product
   {
    
    $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        
    if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
        $data['image'] = $data['image']->store('products', 'public');
    }

        return Product::create($data);
   }

   public function edit(Product $product)
   {
      return $categories = Category::all();
   }

   public function update(array $data , Product $product){

    $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
     if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
     if ($product->image && Storage::disk('public')->exists($product->image)) {
         Storage::disk('public')->delete($product->image);
     }

    $data['image'] = $data['image']->store('products', 'public');
    }
     return $product->update($data);
   }


       public function destroy(Product $product): void
    {
        $image = $product->image;

        $product->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }
    }
}
