<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'customers';

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'password',
        'profile_image',
        'remember_token',
        'remember_expires',
        'last_login',
        'gender',
        'email_verified',
        'status',
        'google_id',
        'login_type',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'google_id',
    ];

    protected $casts = [
        'email_verified'   => 'boolean',
        'remember_expires' => 'datetime',
        'last_login'       => 'datetime',
    ];

    // Relationships - Fix foreign keys to 'customer_id'
    public function addresses()
    {
        return $this->hasMany(CustomerAddress::class, 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class, 'user_id');
    }

    public function wishlistItems()
    {
        return $this->hasMany(Wishlist::class, 'customer_id');
    }

    public function couponUsages()
    {
        return $this->hasMany(CouponUsage::class, 'customer_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeBanned($query)
    {
        return $query->where('status', 'banned');
    }

    public function scopeEmailVerified($query)
    {
        return $query->where('email_verified', true);
    }

    // Accessors
    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image) {
            return asset('storage/' . $this->profile_image);
        }
        return null;
    }

    public function getInitialsAttribute()
    {
        $names = explode(' ', $this->full_name);
        $initials = '';

        foreach ($names as $name) {
            $initials .= strtoupper(substr($name, 0, 1));
        }

        return $initials;
    }
}
