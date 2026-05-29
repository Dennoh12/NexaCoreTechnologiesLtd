@extends('layouts.client')
@section('title', 'Profile Settings')
@section('page-title', 'Profile Settings')

@section('content')

<div class="max-w-2xl mx-auto space-y-6">

    {{-- Profile Photo --}}
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">Profile Photo</h3>
        <div class="flex items-center gap-5">
            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-4 border-slate-100">
            <form method="POST" action="{{ route('client.profile.photo') }}" enctype="multipart/form-data" class="flex-1">
                @csrf
                <label class="label">Upload new photo</label>
                <div class="flex gap-2">
                    <input type="file" name="photo" accept="image/*" required
                           class="block text-sm text-nexatext border border-slate-300 rounded-lg px-3 py-2 flex-1 cursor-pointer file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-primary file:text-white">
                    <button type="submit" class="btn-primary btn-sm whitespace-nowrap">Save</button>
                </div>
                @error('photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </form>
        </div>
    </div>

    {{-- Profile Info --}}
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">Personal Information</h3>
        <form method="POST" action="{{ route('client.profile.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="input" placeholder="+254 700 000 000">
                </div>
                <div>
                    <label class="label">Company Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" class="input" placeholder="Optional">
                </div>
            </div>
            <button type="submit" class="btn-primary">Save Changes</button>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">Change Password</h3>
        <form method="POST" action="{{ route('client.profile.password') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="label">Current Password</label>
                <input type="password" name="current_password" required class="input @error('current_password') border-red-500 @enderror">
                @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">New Password</label>
                    <input type="password" name="password" required class="input @error('password') border-red-500 @enderror" placeholder="Min. 8 characters">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required class="input">
                </div>
            </div>
            <button type="submit" class="btn-primary">Update Password</button>
        </form>
    </div>

</div>

@endsection
