<?php

namespace App\Models;

use App\Models\BlogComments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blogs extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'blogs';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'slug',
        'category',
        'sub_category',
        'banner_image',
        'excerpt',
        'content_top',
        'content_middle',
        'content_bottom',
        'image_one',
        'image_two',
        'quote_text',
        'quote_author',
        'published_at',
        'author_id',
        'is_published',
        'meta_title',
        'meta_description',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the author of the blog
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get the tags associated with the blog
     */
    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'blog_tag', 'blog_id', 'tag_id')
            ->withTimestamps();
    }

    /**
     * Get the comments for the blog
     */
    public function comments()
    {
        return $this->hasMany(BlogComments::class, 'blog_id');
    }

    /**
     * Get only approved comments (parent comments only, not replies)
     */
    public function approvedComments()
    {
        return $this->hasMany(BlogComments::class, 'blog_id')
            ->where('is_approved', 1)
            ->whereNull('parent_id')
            ->with('replies')
            ->latest();
    }

    /**
     * Get comment count
     */
    public function getCommentCountAttribute()
    {
        return $this->comments()->where('is_approved', 1)->count();
    }

    /**
     * Scope to get only published blogs
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', 1)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Scope to get draft blogs
     */
    public function scopeDraft($query)
    {
        return $query->where('is_published', 0);
    }

    /**
     * Scope to filter by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to search blogs
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('excerpt', 'like', "%{$search}%")
                ->orWhere('content_top', 'like', "%{$search}%");
        });
    }

    /**
     * Get the blog's URL
     */
    public function getUrlAttribute()
    {
        return route('blog.show', $this->slug);
    }

    /**
     * Get the blog's banner image URL
     */
    public function getBannerImageUrlAttribute()
    {
        if ($this->banner_image) {
            return asset('assets/uploads/blogs/' . $this->banner_image);
        }
        return asset('assets/images/default-blog.jpg'); // Default image
    }

    /**
     * Get the blog's first additional image URL
     */
    public function getImageOneUrlAttribute()
    {
        if ($this->image_one) {
            return asset('assets/uploads/blogs/' . $this->image_one);
        }
        return null;
    }

    /**
     * Get the blog's second additional image URL
     */
    public function getImageTwoUrlAttribute()
    {
        if ($this->image_two) {
            return asset('assets/uploads/blogs/' . $this->image_two);
        }
        return null;
    }

    /**
     * Get formatted published date
     */
    public function getPublishedDateAttribute()
    {
        if ($this->published_at) {
            return $this->published_at->format('M d, Y');
        }
        return null;
    }

    /**
     * Get reading time estimate
     */
    public function getReadingTimeAttribute()
    {
        $content = strip_tags($this->content_top . ' ' . $this->content_middle . ' ' . $this->content_bottom);
        $wordCount = str_word_count($content);
        $minutes = ceil($wordCount / 200); // Average reading speed
        return $minutes . ' min read';
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically generate slug from title if not provided
        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = \Illuminate\Support\Str::slug($blog->title);
            }
        });

        // Set published_at when publishing for the first time
        static::saving(function ($blog) {
            if ($blog->is_published && !$blog->published_at) {
                $blog->published_at = now();
            }
        });
    }
}
