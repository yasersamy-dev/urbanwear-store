<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $products = [
            'Tees' => [
                ['Basic White Tee', 250],
                ['Black Oversized Tee', 300],
                ['Printed Cotton Tee', 280],
                ['Relaxed Fit Tee', 270],
                ['Street Style Tee', 320],
                ['Classic Logo Tee', 260],
            ],

            'Hoodies' => [
                ['Grey Hoodie', 650],
                ['Black Zip Hoodie', 720],
                ['Oversized Hoodie', 780],
                ['Winter Hoodie', 820],
                ['Minimal Hoodie', 700],
                ['Premium Cotton Hoodie', 850],
            ],

            'Bottoms' => [
                ['Slim Fit Jeans', 550],
                ['Cargo Pants', 600],
                ['Jogger Pants', 520],
                ['Classic Chino', 580],
                ['Relaxed Sweatpants', 500],
                ['Denim Pants', 620],
            ],
        ];

        foreach ($products as $categoryName => $items) {
            $category = Category::where('name', $categoryName)->first();

            foreach ($items as [$name, $price]) {
                Product::create([
                    'category_id' => $category->id,
                    'name'        => $name,
                    'slug'        => Str::slug($name),
                    'description' => "High quality {$categoryName} made from premium materials.",
                    'price'       => $price,
                    'old_price'   => rand(0, 1) ? $price + 100 : null,
                    'stock'       => rand(5, 50),
                    'is_active'   => true,
                    'image'       => 'products/default.png',
                ]);
            }
        }
    }
    
}
