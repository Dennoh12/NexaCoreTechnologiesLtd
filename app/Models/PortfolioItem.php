<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    protected $fillable = [
        'title', 'category', 'client_name', 'thumbnail', 'gallery',
        'description', 'technologies', 'live_url', 'completion_date', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'gallery'         => 'array',
            'technologies'    => 'array',
            'completion_date' => 'date',
            'is_featured'     => 'boolean',
        ];
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return asset('storage/' . $this->thumbnail);
        }
        return asset('images/portfolio-placeholder.jpg');
    }
}
