<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroBanner extends Model
{
    protected $table = 'hero_banners';

    protected $fillable = [
        'image',
        'link',
        'alt_text',
        'status',
        'sort_order'
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('assets/uploads/banners/' . $this->image) : null;
    }
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
