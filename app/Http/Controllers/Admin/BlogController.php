<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with(['author', 'category']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $posts = $query->latest()->paginate(15);
        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::orderBy('name')->get();
        return view('admin.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category_id'  => 'nullable|exists:blog_categories,id',
            'excerpt'      => 'nullable|string|max:500',
            'content'      => 'required|string',
            'tags'         => 'nullable|string',
            'status'       => 'required|in:draft,published',
            'featured_image' => 'nullable|image|max:5120',
        ]);

        $slug = Str::slug($request->title);
        $base = $slug;
        $i = 1;
        while (BlogPost::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('blog', 'public');
        }

        BlogPost::create([
            'author_id'      => auth()->id(),
            'category_id'    => $request->category_id,
            'title'          => $request->title,
            'slug'           => $slug,
            'excerpt'        => $request->excerpt,
            'content'        => $request->content,
            'featured_image' => $imagePath,
            'tags'           => $request->tags ? array_map('trim', explode(',', $request->tags)) : null,
            'status'         => $request->status,
            'published_at'   => $request->status === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post created.');
    }

    public function edit(BlogPost $blog)
    {
        $categories = BlogCategory::orderBy('name')->get();
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, BlogPost $blog)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'category_id'    => 'nullable|exists:blog_categories,id',
            'excerpt'        => 'nullable|string|max:500',
            'content'        => 'required|string',
            'tags'           => 'nullable|string',
            'status'         => 'required|in:draft,published',
            'featured_image' => 'nullable|image|max:5120',
        ]);

        $data = [
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'excerpt'     => $request->excerpt,
            'content'     => $request->content,
            'tags'        => $request->tags ? array_map('trim', explode(',', $request->tags)) : null,
            'status'      => $request->status,
        ];

        if ($request->status === 'published' && !$blog->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        }

        $blog->update($data);

        return back()->with('success', 'Post updated.');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Post deleted.');
    }
}
