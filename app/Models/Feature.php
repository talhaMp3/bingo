<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Accessor for icon full URL
     * DB stores only filename (e.g. "abc.jpg")
     */
    public function getIconPathAttribute($value)
    {
        if (!$value) {
            return null;
        }

        return asset('storage/feature/' . $value);
    }

    /**
     * Accessor for main image full URL
     */
    public function getMainImagePathAttribute($value)
    {
        if (!$value) {
            return null;
        }

        return asset('storage/cyclecity-images/' . $value);
    }
}
