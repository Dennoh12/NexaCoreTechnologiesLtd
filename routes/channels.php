<?php

use Illuminate\Support\Facades\Broadcast;

// Private chat between two users; channel name is conversation.{lowerId}.{higherId}
Broadcast::channel('conversation.{userA}.{userB}', function ($user, int $userA, int $userB) {
    return $user->id === $userA || $user->id === $userB;
});
