<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'sender_id', 'receiver_id', 'body', 'file_path', 'file_name', 'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public static function channelFor(int $userA, int $userB): string
    {
        return 'conversation.' . min($userA, $userB) . '.' . max($userA, $userB);
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->file_path ? route('messages.attachment', $this) : null;
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
