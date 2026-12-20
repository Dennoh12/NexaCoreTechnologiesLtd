<x-guest-layout title="Reset password" heading="Set a new password" subheading="Choose a strong password you don't use anywhere else.">
    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div>
            <label for="email" class="label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autocomplete="username"
                   class="input py-3 @error('email') border-red-400 @enderror">
            @error('email') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="label">New password</label>
            <input id="password" type="password" name="password" required autofocus autocomplete="new-password"
                   class="input py-3 @error('password') border-red-400 @enderror" placeholder="Min. 8 characters">
            @error('password') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="label">Confirm new password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input py-3">
        </div>
        <button type="submit" class="btn-primary btn-lg w-full">Reset password</button>
    </form>
</x-guest-layout>
