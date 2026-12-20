<x-guest-layout title="Sign in" heading="Welcome back" subheading="Sign in to your client portal to manage your projects.">
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="input py-3 @error('email') border-red-400 @enderror" placeholder="you@company.com">
            @error('email') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>
        <div x-data="{ show: false }">
            <div class="flex justify-between items-center mb-1.5">
                <label for="password" class="label mb-0">Password</label>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-primary hover:text-accent">Forgot password?</a>
                @endif
            </div>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password"
                       class="input py-3 pr-12 @error('password') border-red-400 @enderror" placeholder="••••••••">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-dark" :aria-label="show ? 'Hide password' : 'Show password'">
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg x-cloak x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
            @error('password') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>
        <label for="remember" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
            <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary/30">
            <span class="text-sm text-muted">Keep me signed in</span>
        </label>
        <button type="submit" class="btn-primary btn-lg w-full">Sign in</button>
    </form>

    <x-slot:footer>
        New to NexaCore? <a href="{{ route('register') }}" class="font-semibold text-primary hover:text-accent">Create a client account</a>
    </x-slot:footer>
</x-guest-layout>
