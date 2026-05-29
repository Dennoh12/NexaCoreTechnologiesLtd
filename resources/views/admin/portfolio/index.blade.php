@extends('layouts.admin')
@section('title', 'Portfolio')
@section('page-title', 'Portfolio')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $items->count() }} items</p>
    <a href="{{ route('admin.portfolio.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Portfolio Item
    </a>
</div>

@if($items->count() > 0)
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @foreach($items as $item)
    <div class="card p-0 overflow-hidden group">
        @if($item->thumbnail)
        <div class="relative overflow-hidden h-44">
            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @if($item->is_featured)
            <div class="absolute top-2 left-2"><span class="badge-blue text-xs">Featured</span></div>
            @endif
        </div>
        @else
        <div class="h-44 bg-slate-100 flex items-center justify-center">
            <svg class="w-12 h-12 text-muted/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        @endif
        <div class="p-4">
            <p class="font-semibold text-dark text-sm">{{ $item->title }}</p>
            <p class="text-xs text-muted mt-0.5">{{ $item->category }}</p>
            <div class="flex items-center gap-2 mt-3">
                <a href="{{ route('admin.portfolio.edit', $item) }}" class="text-primary text-xs font-medium hover:underline">Edit</a>
                <form method="POST" action="{{ route('admin.portfolio.destroy', $item) }}" class="inline ml-auto">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-red-500 hover:text-red-700" data-confirm="Delete this item?">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card text-center py-12">
    <svg class="w-16 h-16 text-muted/20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
    <p class="text-muted">No portfolio items yet.</p>
    <a href="{{ route('admin.portfolio.create') }}" class="btn-primary mt-4">Add First Item</a>
</div>
@endif

@endsection
