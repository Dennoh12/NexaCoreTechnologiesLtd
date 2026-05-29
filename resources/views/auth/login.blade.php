<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — NexaCore Technologies Ltd</title>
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
        <p class="text-muted mt-2 text-sm">Sign in to your account</p>
    </div>

    <div class="card">
        @if(session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm">{{ session('status') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-5 text-sm">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label class="label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="input @error('email') border-red-500 @enderror"
                       placeholder="you@example.com">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="label mb-0">Password</label>
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-primary hover:underline">Forgot password?</a>
                    @endif
                </div>
                <input type="password" name="password" required
                       class="input @error('password') border-red-500 @enderror"
                       placeholder="••••••••">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember" class="rounded border-slate-300 text-primary focus:ring-primary">
                <label for="remember" class="text-sm text-muted cursor-pointer">Remember me</label>
            </div>
            <button type="submit" class="btn-primary w-full justify-center py-3">Sign In</button>
        </form>

        <p class="text-center text-sm text-muted mt-5">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">Create Account</a>
        </p>
    </div>

    <p class="text-center text-xs text-muted mt-4">
        <a href="{{ route('home') }}" class="hover:text-primary">← Back to Website</a>
    </p>
</div>

</body>
</html>
