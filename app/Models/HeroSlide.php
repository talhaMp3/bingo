<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $table = 'hero_slides';

    protected $fillable = [
        'title',
        'subtitle',
        'btn1_text',
        'btn1_link',
        'btn2_text',
        'btn2_link',
        'badge_text',
        'price_text',
        'image',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('assets/uploads/hero_slide/' . $this->image) : null;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
