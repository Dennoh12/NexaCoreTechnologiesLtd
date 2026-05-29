<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = ['photo', 'name', 'role', 'bio', 'social_links', 'order'];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=1D4ED8&color=fff&size=256";
    }
}
