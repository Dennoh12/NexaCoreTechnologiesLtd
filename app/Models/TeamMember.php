<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    protected $fillable = [
        'photo', 'name', 'slug', 'role', 'location', 'email', 'phone', 'website',
        'bio', 'about', 'skills', 'experience', 'education', 'certifications',
        'cv_file', 'social_links', 'order',
    ];

    protected function casts(): array
    {
        return [
            'social_links'   => 'array',
            'skills'         => 'array',
            'experience'     => 'array',
            'education'      => 'array',
            'certifications' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (TeamMember $member) {
            if (blank($member->slug)) {
                $member->slug = static::uniqueSlug($member->name, $member->id);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'member';
        $slug = $base;
        for ($i = 2; static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }
        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=1D4ED8&color=fff&size=256";
    }

    public function getCvUrlAttribute(): ?string
    {
        return $this->cv_file ? asset('storage/' . $this->cv_file) : null;
    }

    public function getFirstNameAttribute(): string
    {
        return Str::before(trim($this->name), ' ') ?: $this->name;
    }
}
