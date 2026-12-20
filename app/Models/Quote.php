<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'company_name', 'services',
        'description', 'budget', 'timeline', 'source', 'status',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
        ];
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'new'       => '<span class="badge-blue">New</span>',
            'reviewed'  => '<span class="badge-yellow">Reviewed</span>',
            'converted' => '<span class="badge-green">Converted</span>',
            'rejected'  => '<span class="badge-red">Rejected</span>',
            default     => '<span class="badge-gray">Unknown</span>',
        };
    }
}
