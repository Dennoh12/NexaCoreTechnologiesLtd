<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public readonly Message $message)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(Message::channelFor($this->message->sender_id, $this->message->receiver_id)),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id'             => $this->message->id,
            'sender_id'      => $this->message->sender_id,
            'receiver_id'    => $this->message->receiver_id,
            'body'           => $this->message->body,
            'file_name'      => $this->message->file_name,
            'attachment_url' => $this->message->attachment_url,
            'time'           => $this->message->created_at->format('H:i'),
        ];
    }
}
