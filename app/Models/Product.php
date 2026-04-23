<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Product extends Model
{
    protected $fillable=[
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'old_price',
        'stock',
        'is_active',
        'image'
    ];

        public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders(){
        return $this->belongsToMany(Order::class, 'order_items')
                    ->withPivot('quantity', 'price');
    }

        protected static function booted(){
        static::saved(function($product){
            Cache::forget('home_categories');
            Cache::forget("category_{$product->category->id}_products");
        });
        static::deleted(function($product){
            Cache::forget('home_categories');
            Cache::forget("category_{$product->category->id}_products");
        });
    }
}
