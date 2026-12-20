<x-guest-layout title="Confirm password" heading="Confirm your password" subheading="This is a secure area. Please confirm your password before continuing.">
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf
        <div>
            <label for="password" class="label">Password</label>
            <input id="password" type="password" name="password" required autofocus autocomplete="current-password"
                   class="input py-3 @error('password') border-red-400 @enderror">
            @error('password') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn-primary btn-lg w-full">Confirm</button>
    </form>
</x-guest-layout>
