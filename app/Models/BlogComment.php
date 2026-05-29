<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogComment extends Model
{
    protected $fillable = ['post_id', 'name', 'email', 'body', 'is_approved'];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    public function post()
    {
        return $this->belongsTo(BlogPost::class, 'post_id');
    }
}
