@extends('layouts.admin')
@section('title', 'Add Client')
@section('page-title', 'Add Client')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.clients.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Clients
    </a>
</div>

<div class="max-w-2xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">New Client Account</h3>
        <form method="POST" action="{{ route('admin.clients.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="input @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="input" placeholder="07XX XXX XXX">
                </div>
                <div>
                    <label class="label">Company Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}" class="input">
                </div>
            </div>
            <div>
                <label class="label">Password</label>
                <input type="password" name="password" required class="input @error('password') border-red-500 @enderror" placeholder="Min. 8 characters">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="input">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Create Client</button>
                <a href="{{ route('admin.clients.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
