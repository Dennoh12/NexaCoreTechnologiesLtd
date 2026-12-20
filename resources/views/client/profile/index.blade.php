@extends('layouts.client')
@section('title', 'Profile Settings')
@section('page-title', 'Profile Settings')

@section('content')
@php $err = 'mt-1.5 text-xs font-medium text-red-600'; @endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header card --}}
    <div class="card-flush">
        <div class="h-24 sm:h-28 bg-gradient-to-r from-primary via-indigo-600 to-sky-500"></div>
        <div class="px-5 sm:px-8 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-10 sm:-mt-12">
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                     class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover ring-4 ring-white bg-white shadow-md">
                <div class="min-w-0 flex-1 sm:pb-1">
                    <h2 class="text-xl font-bold text-dark truncate">{{ $user->name }}</h2>
                    <p class="text-sm text-muted truncate">{{ $user->email }}@if($user->company_name) · {{ $user->company_name }}@endif</p>
                </div>
            </div>

            <form method="POST" action="{{ route('client.profile.photo') }}" enctype="multipart/form-data"
                  class="mt-6 flex flex-col sm:flex-row sm:items-end gap-3">
                @csrf
                <div class="flex-1 min-w-0">
                    <label for="photo" class="label">Profile photo</label>
                    <input id="photo" type="file" name="photo" accept="image/*" required
                           class="block w-full min-w-0 text-sm text-muted rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-1.5 cursor-pointer
                                  file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/15">
                    <p class="mt-1.5 text-xs text-muted">JPG or PNG, up to 2 MB.</p>
                    @error('photo') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-secondary sm:mb-6">Upload photo</button>
            </form>
        </div>
    </div>

    {{-- Personal information --}}
    <div class="card lg:p-8">
        <div class="grid lg:grid-cols-3 gap-6 lg:gap-10">
            <div>
                <h3 class="card-title">Personal information</h3>
                <p class="mt-1 text-sm text-muted">Update your name, contact details and company.</p>
            </div>
            <form method="POST" action="{{ route('client.profile.update') }}" class="lg:col-span-2">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div>
                        <label for="name" class="label">Full name <span class="text-red-500">*</span></label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" class="input @error('name') border-red-400 @enderror">
                        @error('name') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="label">Email address <span class="text-red-500">*</span></label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="input @error('email') border-red-400 @enderror">
                        @error('email') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="label">Phone number</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" class="input @error('phone') border-red-400 @enderror" placeholder="+254 700 000 000">
                        @error('phone') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="company_name" class="label">Company</label>
                        <input id="company_name" type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" autocomplete="organization" class="input" placeholder="Optional">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Password --}}
    <div class="card lg:p-8">
        <div class="grid lg:grid-cols-3 gap-6 lg:gap-10">
            <div>
                <h3 class="card-title">Change password</h3>
                <p class="mt-1 text-sm text-muted">Use at least 8 characters with a mix of letters, numbers and symbols.</p>
            </div>
            <form method="POST" action="{{ route('client.profile.password') }}" class="lg:col-span-2">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div class="sm:col-span-2">
                        <label for="current_password" class="label">Current password</label>
                        <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="input @error('current_password') border-red-400 @enderror">
                        @error('current_password') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="label">New password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="input @error('password') border-red-400 @enderror" placeholder="Min. 8 characters">
                        @error('password') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Confirm new password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Update password</button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
