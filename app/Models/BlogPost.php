<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'author_id', 'category_id', 'title', 'slug', 'excerpt',
        'content', 'featured_image', 'tags', 'status', 'views', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'tags'         => 'array',
            'published_at' => 'datetime',
            'views'        => 'integer',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class, 'post_id')->where('is_approved', true)->latest();
    }

    public function allComments()
    {
        return $this->hasMany(BlogComment::class, 'post_id')->latest();
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return asset('images/blog-placeholder.jpg');
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }
}
