<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    protected $table = 'landing_page';

    protected $fillable = [
        'banner_image',
        'circle_image',
        'heading',
        'description',
        'primary_btn_text',
        'primary_btn_link',
        'secondary_btn_text',
        'secondary_btn_link',
        'features',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getFeaturesArrayAttribute()
    {
        return json_decode($this->features, true) ?? [];
    }
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
