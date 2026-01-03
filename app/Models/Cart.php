<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'cart';

    protected $guarded = [];

    // Relationship with Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'user_id');
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    // Relationship with Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Calculate total price for this cart item
    public function getTotalAttribute()
    {
        $price = $this->product->discount_price > 0
            ? $this->product->discount_price
            : $this->product->price;

        return $price * $this->quantity;
    }
}
