<x-guest-layout title="Create account" heading="Create your account" subheading="Get access to the NexaCore client portal in under a minute." wide="1">
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div class="form-grid">
            <div class="sm:col-span-2">
                <label for="name" class="label">Full name <span class="text-red-500">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="input py-3 @error('name') border-red-400 @enderror" placeholder="Jane Wanjiku">
                @error('name') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="label">Email address <span class="text-red-500">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       class="input py-3 @error('email') border-red-400 @enderror" placeholder="you@company.com">
                @error('email') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="label">Phone number</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                       class="input py-3 @error('phone') border-red-400 @enderror" placeholder="+254 700 000 000">
                @error('phone') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="company_name" class="label">Company <span class="text-muted font-normal">(optional)</span></label>
                <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}" autocomplete="organization"
                       class="input py-3" placeholder="Your company name">
            </div>
            <div>
                <label for="password" class="label">Password <span class="text-red-500">*</span></label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="input py-3 @error('password') border-red-400 @enderror" placeholder="Min. 8 characters">
                @error('password') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="label">Confirm password <span class="text-red-500">*</span></label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="input py-3" placeholder="Repeat password">
            </div>
        </div>

        <p class="flex items-start gap-2.5 rounded-xl bg-primary/5 ring-1 ring-inset ring-primary/10 px-4 py-3 text-xs text-slate-600 leading-relaxed">
            <svg class="w-4 h-4 text-primary flex-shrink-0 mt-px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
            By creating an account you agree to our terms of service. We'll send a link to confirm your email address.
        </p>

        <button type="submit" class="btn-primary btn-lg w-full">Create account</button>
    </form>

    <x-slot:footer>
        Already have an account? <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-accent">Sign in</a>
    </x-slot:footer>
</x-guest-layout>
