<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password — NexaCore Technologies Ltd</title>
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
        <p class="text-muted mt-2 text-sm">Reset your password</p>
    </div>
    <div class="card">
        @if(session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm">{{ session('status') }}</div>
        @endif
        <p class="text-muted text-sm mb-5">Enter your email address and we'll send you a link to reset your password.</p>
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input @error('email') border-red-500 @enderror" placeholder="you@example.com">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="btn-primary w-full justify-center py-3">Send Reset Link</button>
        </form>
        <p class="text-center text-sm text-muted mt-4">
            <a href="{{ route('login') }}" class="text-primary hover:underline">← Back to Login</a>
        </p>
    </div>
</div>
</body>
</html>
