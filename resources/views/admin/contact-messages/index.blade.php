@extends('layouts.admin')
@section('title', 'Contact Messages')
@section('page-title', 'Contact Messages')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $messages->total() }} total messages &middot; {{ $unreadCount }} unread</p>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..." class="input flex-1 min-w-48">
        <select name="status" class="input w-44">
            <option value="">All Messages</option>
            <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread</option>
            <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.contact-messages.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Name</th>
                    <th class="table-th">Email</th>
                    <th class="table-th">Service</th>
                    <th class="table-th">Message</th>
                    <th class="table-th">Date</th>
                    <th class="table-th">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($messages as $message)
                <tr class="hover:bg-slate-50/50 {{ $message->is_read ? '' : 'font-semibold bg-blue-50/40' }}">
                    <td class="table-td text-sm text-dark">
                        @unless($message->is_read)<span class="inline-block w-2 h-2 rounded-full bg-primary mr-1.5"></span>@endunless
                        {{ $message->name }}
                    </td>
                    <td class="table-td text-sm">{{ $message->email }}</td>
                    <td class="table-td text-xs text-muted">{{ $message->service ?? 'N/A' }}</td>
                    <td class="table-td text-xs text-muted max-w-xs">{{ \Illuminate\Support\Str::limit($message->message, 60) }}</td>
                    <td class="table-td text-xs text-muted">{{ $message->created_at->format('d M Y') }}</td>
                    <td class="table-td">
                        <a href="{{ route('admin.contact-messages.show', $message) }}" class="text-primary text-xs font-medium hover:underline">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-td text-center py-10 text-muted">No messages found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $messages->withQueryString()->links() }}</div>
</div>

@endsection
