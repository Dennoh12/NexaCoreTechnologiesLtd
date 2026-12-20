<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::where('status', 'published')->with(['author', 'category']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('tag')) {
            $query->whereJsonContains('tags', $request->tag);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $request->search . '%');
            });
        }

        $posts      = $query->latest('published_at')->paginate(9);
        $categories = BlogCategory::withCount(['posts' => fn($q) => $q->where('status', 'published')])->get();

        return view('public.blog', compact('posts', 'categories'));
    }

    public function show(string $slug)
    {
        $post = BlogPost::where('slug', $slug)
            ->where('status', 'published')
            ->with(['author', 'category', 'comments'])
            ->firstOrFail();

        $post->incrementViews();

        $related = BlogPost::where('status', 'published')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.blog-post', compact('post', 'related'));
    }

    public function comment(Request $request, string $slug)
    {
        $post = BlogPost::where('slug', $slug)->where('status', 'published')->firstOrFail();

        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'body'  => 'required|string|max:1000',
        ]);

        $comment = $post->allComments()->create($validated);

        app(\App\Services\NotificationService::class)->notifyAdmin(
            'New Blog Comment',
            "{$comment->name} commented on \"{$post->title}\" and is awaiting approval.",
            'general',
            route('admin.blog-comments.index')
        );

        return back()->with('success', 'Your comment has been submitted and is awaiting approval. Thank you!');
    }
}
