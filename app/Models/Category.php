<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'parent_id',
        'status',
        'meta_title',
        'meta_description',
        'banner_image'
    ];



    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class); // adjust FK/table if needed
    }
    
    // Get only parent categories
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id')->where('status', 'active');
    }

    // Get active categories
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
