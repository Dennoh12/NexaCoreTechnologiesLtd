<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $admin = User::where('role', 'admin')->first();

        $messages = Message::where(function ($q) use ($user, $admin) {
            $q->where('sender_id', $user->id)->where('receiver_id', $admin->id);
        })->orWhere(function ($q) use ($user, $admin) {
            $q->where('sender_id', $admin->id)->where('receiver_id', $user->id);
        })->orderBy('created_at')->get();

        // Mark all admin messages as read
        Message::where('sender_id', $admin->id)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('client.messages.index', compact('messages', 'admin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'body'        => 'nullable|required_without:file|string|max:5000',
            'file'        => 'nullable|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg,zip',
        ]);

        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            return back()->with('error', 'Could not send message. No admin found.');
        }

        $data = [
            'sender_id'   => auth()->id(),
            'receiver_id' => $admin->id,
            'body'        => $request->body,
        ];

        if ($request->hasFile('file')) {
            $path         = $request->file('file')->store('messages', 'local');
            $data['file_path'] = $path;
            $data['file_name'] = $request->file('file')->getClientOriginalName();
        }

        $message = Message::create($data);

        try {
            broadcast(new MessageSent($message));
        } catch (\Throwable $e) {
            // Real-time delivery is best-effort; the message is already saved
            report($e);
        }

        app(NotificationService::class)->notifyNewMessage($admin->id, auth()->id(), auth()->user()->name);

        return back()->with('success', 'Message sent.');
    }

    public function markRead(Request $request)
    {
        Message::where('receiver_id', auth()->id())->where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
