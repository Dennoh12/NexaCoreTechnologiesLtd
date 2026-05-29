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
            'new'       => '<span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">New</span>',
            'reviewed'  => '<span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">Reviewed</span>',
            'converted' => '<span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Converted</span>',
            'rejected'  => '<span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded-full">Rejected</span>',
            default     => '<span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-800 rounded-full">Unknown</span>',
        };
    }
}
