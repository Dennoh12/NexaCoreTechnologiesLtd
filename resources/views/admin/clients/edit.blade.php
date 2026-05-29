@extends('layouts.admin')
@section('title', 'Edit Client')
@section('page-title', 'Edit Client')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.clients.show', $client) }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to {{ $client->name }}
    </a>
</div>

<div class="max-w-2xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">Edit Client Details</h3>
        <form method="POST" action="{{ route('admin.clients.update', $client) }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $client->name) }}" required class="input @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $client->email) }}" required class="input @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" class="input @error('phone') border-red-500 @enderror" placeholder="07XX XXX XXX">
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Company Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $client->company_name) }}" class="input">
                </div>
            </div>
            <div>
                <label class="label">New Password <span class="text-muted font-normal">(leave blank to keep current)</span></label>
                <input type="password" name="password" class="input @error('password') border-red-500 @enderror" placeholder="Min. 8 characters">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Account Status</label>
                <select name="is_active" class="input">
                    <option value="1" {{ $client->is_active ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$client->is_active ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('admin.clients.show', $client) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
