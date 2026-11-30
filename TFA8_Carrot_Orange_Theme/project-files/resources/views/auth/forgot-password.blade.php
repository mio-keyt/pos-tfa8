<x-guest-layout>
    <p class="auth-eyebrow">Let's get you back in</p>
    <h1 class="auth-title">Forgot your password?</h1>
    <p class="auth-description">Enter your email address and we'll send you a link to choose a new password.</p>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="auth-form">
        @csrf

        <div class="field">
            <x-input-label for="email" value="Email address" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="you@example.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button>Send reset link</x-primary-button>
    </form>

    <p class="auth-links"><a href="{{ route('login') }}">Back to sign in</a></p>
</x-guest-layout>
