<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandLogo extends Model
{
    use HasFactory;
    protected $table = 'brand_logos';
    protected $guarded = [];
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
