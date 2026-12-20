<x-guest-layout title="Forgot password" heading="Forgot your password?" subheading="Enter the email you signed up with and we'll send you a secure reset link.">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                   class="input py-3 @error('email') border-red-400 @enderror" placeholder="you@company.com">
            @error('email') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn-primary btn-lg w-full">Send reset link</button>
    </form>

    <x-slot:footer>
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-semibold text-primary hover:text-accent">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Back to sign in
        </a>
    </x-slot:footer>
</x-guest-layout>
