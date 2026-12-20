<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'user_id', 'project_id', 'name', 'file_path', 'file_type', 'file_size',
    ];

    /**
     * Documents are stored privately; ones uploaded before that change still live on the public disk.
     */
    public function storageDisk(): \Illuminate\Filesystem\FilesystemAdapter
    {
        $local = \Illuminate\Support\Facades\Storage::disk('local');
        return $local->exists($this->file_path) ? $local : \Illuminate\Support\Facades\Storage::disk('public');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024) return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }
}
