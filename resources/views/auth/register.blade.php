<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register — NexaCore Technologies Ltd</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background min-h-screen flex items-center justify-center p-4 py-10">

<div class="w-full max-w-lg">
    <div class="text-center mb-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
            <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center">
                <span class="text-white font-bold text-xl">N</span>
            </div>
            <span class="font-bold text-dark text-2xl">NexaCore<span class="text-primary">Tech</span></span>
        </a>
        <p class="text-muted mt-2 text-sm">Create your client account</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="label">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="input @error('name') border-red-500 @enderror" placeholder="John Doe">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="input @error('email') border-red-500 @enderror" placeholder="john@example.com">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}"
                           class="input" placeholder="+254 700 000 000">
                </div>
                <div class="sm:col-span-2">
                    <label class="label">Company Name <span class="text-muted text-xs">(Optional)</span></label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}"
                           class="input" placeholder="Your company name">
                </div>
                <div>
                    <label class="label">Password *</label>
                    <input type="password" name="password" required
                           class="input @error('password') border-red-500 @enderror" placeholder="Min. 8 characters">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required
                           class="input" placeholder="Repeat password">
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 text-xs text-blue-700">
                By registering, you agree to our Terms of Service. An email verification will be sent to your address.
            </div>

            <button type="submit" class="btn-primary w-full justify-center py-3">Create Account</button>
        </form>

        <p class="text-center text-sm text-muted mt-5">
            Already have an account?
            <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">Sign In</a>
        </p>
    </div>

    <p class="text-center text-xs text-muted mt-4">
        <a href="{{ route('home') }}" class="hover:text-primary">← Back to Website</a>
    </p>
</div>

</body>
</html>
