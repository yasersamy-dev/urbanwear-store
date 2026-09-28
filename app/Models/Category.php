<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    protected $fillable=[
        'name',
        'slug',
        'image'
    ];

      public function products()
    {
        return $this->hasMany(Product::class);
    }

    protected static function booted(){
        static::saved(function($category){
            Cache::forget('home_categories');
            Cache::forget("category_{$category->id}_products");
        });
        static::deleted(function($category){
            Cache::forget('home_categories');
            Cache::forget("category_{$category->id}_products");
        });
    }

}
