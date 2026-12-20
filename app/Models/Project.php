<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'title', 'service_type', 'description',
        'status', 'progress', 'start_date', 'deadline',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'deadline' => 'date',
            'progress' => 'integer',
        ];
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function milestones()
    {
        return $this->hasMany(ProjectMilestone::class)->orderBy('order');
    }

    public function activities()
    {
        return $this->hasMany(ProjectActivity::class)->latest();
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'     => '<span class="badge-yellow">Pending</span>',
            'in_progress' => '<span class="badge-blue">In Progress</span>',
            'review'      => '<span class="badge-purple">Review</span>',
            'completed'   => '<span class="badge-green">Completed</span>',
            'on_hold'     => '<span class="badge-orange">On Hold</span>',
            'cancelled'   => '<span class="badge-red">Cancelled</span>',
            default       => '<span class="badge-gray">Unknown</span>',
        };
    }
}
