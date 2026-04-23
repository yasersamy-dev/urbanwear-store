<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    
    protected $fillable = [

        'user_id',
        'order_number',

        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'customer_city',
        'customer_country',

        'subtotal',
        'shipping_price',
        'discount_amount',
        'total_price',

        'payment_method',
        'payment_status',

        'status',
        'notes',

    ];
    protected $casts = [
    'subtotal' => 'decimal:2',
    'shipping_price' => 'decimal:2',
    'discount_amount' => 'decimal:2',
    'total_price' => 'decimal:2',
   ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items')
                    ->withPivot('quantity', 'price');
    }
}
