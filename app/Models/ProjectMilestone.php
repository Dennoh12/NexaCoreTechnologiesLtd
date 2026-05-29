<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMilestone extends Model
{
    protected $fillable = ['project_id', 'title', 'is_completed', 'due_date', 'order'];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'due_date'     => 'date',
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
