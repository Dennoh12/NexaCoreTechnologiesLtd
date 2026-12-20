<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Support\Facades\Storage;

class MessageAttachmentController extends Controller
{
    public function __invoke(Message $message)
    {
        abort_unless(in_array(auth()->id(), [$message->sender_id, $message->receiver_id]), 403);
        abort_unless($message->file_path, 404);

        // Attachments uploaded before the move to private storage still live on the public disk
        $disk = Storage::disk('local')->exists($message->file_path) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($message->file_path), 404);

        return Storage::disk($disk)->download($message->file_path, $message->file_name ?? basename($message->file_path));
    }
}
