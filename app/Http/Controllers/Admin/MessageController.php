<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        // Get all clients who have messaged or been messaged by admin
        $admin = auth()->user();

        $clientIds = Message::where('sender_id', $admin->id)
            ->orWhere('receiver_id', $admin->id)
            ->selectRaw('CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END as client_id', [$admin->id])
            ->distinct()
            ->pluck('client_id');

        $conversations = User::whereIn('id', $clientIds)
            ->where('role', 'client')
            ->get()
            ->map(function ($client) use ($admin) {
                $client->lastMessage = Message::where(function ($q) use ($client, $admin) {
                    $q->where('sender_id', $client->id)->where('receiver_id', $admin->id);
                })->orWhere(function ($q) use ($client, $admin) {
                    $q->where('sender_id', $admin->id)->where('receiver_id', $client->id);
                })->latest()->first();

                $client->unreadCount = Message::where('sender_id', $client->id)
                    ->where('receiver_id', $admin->id)
                    ->where('is_read', false)
                    ->count();

                return $client;
            })
            ->sortByDesc(fn($c) => optional($c->lastMessage)->created_at);

        return view('admin.messages.index', compact('conversations'));
    }

    public function show(int $userId)
    {
        $admin  = auth()->user();
        $client = User::findOrFail($userId);

        $messages = Message::where(function ($q) use ($client, $admin) {
            $q->where('sender_id', $client->id)->where('receiver_id', $admin->id);
        })->orWhere(function ($q) use ($client, $admin) {
            $q->where('sender_id', $admin->id)->where('receiver_id', $client->id);
        })->orderBy('created_at')->get();

        // Mark client messages as read
        Message::where('sender_id', $client->id)
            ->where('receiver_id', $admin->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $clientIds = Message::where('sender_id', $admin->id)
            ->orWhere('receiver_id', $admin->id)
            ->selectRaw('CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END as client_id', [$admin->id])
            ->distinct()
            ->pluck('client_id');

        $conversations = User::whereIn('id', $clientIds)
            ->where('role', 'client')
            ->get()
            ->map(function ($conv) use ($admin) {
                $conv->lastMessage = Message::where(function ($q) use ($conv, $admin) {
                    $q->where('sender_id', $conv->id)->where('receiver_id', $admin->id);
                })->orWhere(function ($q) use ($conv, $admin) {
                    $q->where('sender_id', $admin->id)->where('receiver_id', $conv->id);
                })->latest()->first();

                $conv->unreadCount = Message::where('sender_id', $conv->id)
                    ->where('receiver_id', $admin->id)
                    ->where('is_read', false)
                    ->count();

                return $conv;
            })
            ->sortByDesc(fn($c) => optional($c->lastMessage)->created_at);

        return view('admin.messages.show', compact('messages', 'client', 'conversations'));
    }

    public function store(Request $request, NotificationService $notifications)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body'        => 'nullable|string|max:5000',
            'file'        => 'nullable|file|max:10240',
        ]);

        $data = [
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'body'        => $request->body,
        ];

        if ($request->hasFile('file')) {
            $path              = $request->file('file')->store('messages', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $request->file('file')->getClientOriginalName();
        }

        Message::create($data);

        $notifications->notifyClientMessage($request->receiver_id, auth()->user()->name);

        return back()->with('success', 'Message sent.');
    }

    public function markRead(Request $request)
    {
        Message::where('receiver_id', auth()->id())->where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
