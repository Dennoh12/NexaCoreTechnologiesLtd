<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use Illuminate\Http\Request;

class BlogCommentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');

        $comments = BlogComment::with('post')
            ->when($status === 'pending', fn ($q) => $q->where('is_approved', false))
            ->when($status === 'approved', fn ($q) => $q->where('is_approved', true))
            ->latest()
            ->paginate(20);

        $pendingCount = BlogComment::where('is_approved', false)->count();

        return view('admin.blog-comments.index', compact('comments', 'status', 'pendingCount'));
    }

    public function approve(BlogComment $comment)
    {
        $comment->update(['is_approved' => true]);
        return back()->with('success', 'Comment approved and now visible on the post.');
    }

    public function unapprove(BlogComment $comment)
    {
        $comment->update(['is_approved' => false]);
        return back()->with('success', 'Comment hidden from the post.');
    }

    public function destroy(BlogComment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Comment deleted.');
    }
}
