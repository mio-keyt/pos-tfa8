<x-guest-layout>
    <p class="auth-eyebrow">A fresh password, a fresh start</p>
    <h1 class="auth-title">Set a new password.</h1>
    <p class="auth-description">Choose a password for your account, then you're ready to get back to work.</p>

    <form method="POST" action="{{ route('password.store') }}" class="auth-form">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="field">
            <x-input-label for="email" value="Email address" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" value="New password" />
            <x-text-input id="password" type="password" name="password" placeholder="Create a new password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="field">
            <x-input-label for="password_confirmation" value="Confirm new password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" placeholder="Enter your new password again" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button>Save new password</x-primary-button>
    </form>

    <p class="auth-links"><a href="{{ route('login') }}">Back to sign in</a></p>
</x-guest-layout>
