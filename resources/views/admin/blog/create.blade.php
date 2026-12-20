@extends('layouts.admin')
@section('title', 'New Post')
@section('page-title', 'New Blog Post')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.blog.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Posts
    </a>
</div>

<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-5">
                <div class="card">
                    <div class="space-y-4">
                        <div>
                            <label class="label">Post Title</label>
                            <input type="text" name="title" value="{{ old('title') }}" required class="input @error('title') border-red-500 @enderror" placeholder="Enter post title...">
                            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label">Excerpt</label>
                            <textarea name="excerpt" rows="2" class="input resize-none" placeholder="Short description...">{{ old('excerpt') }}</textarea>
                        </div>
                        <div>
                            <label class="label">Content</label>
                            <textarea name="content" rows="16" required class="input resize-none font-mono text-sm" placeholder="Write your post content here...">{{ old('content') }}</textarea>
                            @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                <div class="card">
                    <h3 class="font-semibold text-dark mb-4">Publish Settings</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="label">Status</label>
                            <select name="status" class="input">
                                <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>
                        <div>
                            <label class="label">Category</label>
                            <select name="category_id" class="input">
                                <option value="">No category</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="label">Tags (comma separated)</label>
                            <input type="text" name="tags" value="{{ old('tags') }}" class="input" placeholder="laravel, web, tech">
                        </div>
                        <div>
                            <label class="label">Featured Image</label>
                            <input type="file" name="featured_image" accept="image/*" class="input">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-5">
                        <button type="submit" class="btn-primary flex-1 justify-center">Save Post</button>
                        <a href="{{ route('admin.blog.index') }}" class="btn-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection
