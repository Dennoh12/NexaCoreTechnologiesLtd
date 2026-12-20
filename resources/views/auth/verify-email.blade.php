<x-guest-layout title="Verify email">
    <div class="text-center">
        <div class="w-16 h-16 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mx-auto mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-dark tracking-tight">Check your inbox</h1>
        <p class="mt-3 text-sm sm:text-base text-muted leading-relaxed">
            We sent a verification link to <span class="font-semibold text-dark break-all">{{ auth()->user()->email }}</span>.
            Click the link to activate your account. Can't find it? Check your spam folder.
        </p>
    </div>
    <div class="mt-8 space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary btn-lg w-full">Resend verification email</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-ghost w-full">Sign out</button>
        </form>
    </div>
</x-guest-layout>
