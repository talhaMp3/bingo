<?php

namespace App\Models;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Order extends Model
{
    protected $guarded = [];
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'user_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    
    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id');
    }

    public function couponUsages()
    {
        return $this->hasMany(CouponUsage::class, 'order_id');
    }

    public function trackings()
    {
        // order_tracking table, string order_id referencing orders.id
        return $this->hasMany(OrderTracking::class, 'order_id', 'id');
    }
}
