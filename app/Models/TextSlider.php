<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TextSlider extends Model
{
    protected $fillable = [
        'message',
        'status',
        'sort_order',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
