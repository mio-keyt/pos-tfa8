<x-guest-layout>
    <p class="auth-eyebrow">Room for your next chapter</p>
    <h1 class="auth-title">A fresh start.</h1>
    <p class="auth-description">Create your account and bring your everyday work together.</p>

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf

        <div class="field">
            <x-input-label for="name" value="Full name" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" placeholder="Your name" maxlength="255" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="field">
            <x-input-label for="email" value="Email address" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="you@example.com" maxlength="255" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" placeholder="Create a password" required autocomplete="new-password" aria-describedby="password-guidance" />
            <p id="password-guidance" class="form-hint">Use at least 8 characters.</p>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="field">
            <x-input-label for="password_confirmation" value="Confirm password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" placeholder="Enter your password again" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button>
            Create account
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" /></svg>
        </x-primary-button>
    </form>

    <p class="auth-links">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
</x-guest-layout>
