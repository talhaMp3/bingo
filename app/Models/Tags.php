<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tags extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'tags';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Get the blogs associated with this tag
     */
    public function blogs()
    {
        return $this->belongsToMany(Blogs::class, 'blog_tag', 'tag_id', 'blog_id')
            ->withTimestamps();
    }

    /**
     * Get the tag's URL
     */
    public function getUrlAttribute()
    {
        return route('blog.tag', $this->slug);
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically generate slug from name if not provided
        static::creating(function ($tag) {
            if (empty($tag->slug)) {
                $tag->slug = \Illuminate\Support\Str::slug($tag->name);
            }
        });
    }
}
