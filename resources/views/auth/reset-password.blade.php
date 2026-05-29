<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password — NexaCore Technologies Ltd</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
            <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center">
                <span class="text-white font-bold text-xl">N</span>
            </div>
            <span class="font-bold text-dark text-2xl">NexaCore<span class="text-primary">Tech</span></span>
        </a>
    </div>
    <div class="card">
        <h2 class="text-xl font-bold text-dark mb-5">Set New Password</h2>
        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <div>
                <label class="label">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $request->email) }}" required class="input @error('email') border-red-500 @enderror">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">New Password</label>
                <input type="password" name="password" required class="input @error('password') border-red-500 @enderror" placeholder="Min. 8 characters">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="input">
            </div>
            <button type="submit" class="btn-primary w-full justify-center py-3">Reset Password</button>
        </form>
    </div>
</div>
</body>
</html>
