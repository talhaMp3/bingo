<?php

namespace App\Models;

use App\Models\Blogs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BlogComments extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'blog_comments';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'blog_id',
        'parent_id',
        'name',
        'email',
        'comment',
        'is_approved',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_approved' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the blog this comment belongs to
     */
    public function blog()
    {
        return $this->belongsTo(Blogs::class, 'blog_id');
    }

    /**
     * Get the parent comment (for replies)
     */
    public function parent()
    {
        return $this->belongsTo(BlogComments::class, 'parent_id');
    }

    /**
     * Get the replies to this comment
     */
    public function replies()
    {
        return $this->hasMany(BlogComments::class, 'parent_id')
            ->where('is_approved', 1)
            ->latest();
    }

    /**
     * Scope to get only approved comments
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', 1);
    }

    /**
     * Scope to get only pending comments
     */
    public function scopePending($query)
    {
        return $query->where('is_approved', 0);
    }

    /**
     * Scope to get only parent comments (not replies)
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get commenter initials for avatar
     */
    public function getInitialsAttribute()
    {
        $names = explode(' ', $this->name);
        $initials = '';

        foreach ($names as $name) {
            $initials .= strtoupper(substr($name, 0, 1));
        }

        return substr($initials, 0, 2);
    }
}
